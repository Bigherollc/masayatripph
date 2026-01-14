<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\TransportBooking;
use App\Models\TransportVehicle;
use App\Models\TransportVehiclePricing;
use App\Services\GoogleMapsService;
use App\Services\MasayaPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\Checkout\Services\AirwallexService;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use App\Services\MasayaServices;
use Modules\Preference\Models\Currency;

class TransportWizardApiController extends Controller
{
    protected GoogleMapsService $mapsService;

    public function __construct(GoogleMapsService $mapsService)
    {
        $this->mapsService = $mapsService;
    }

    /**
     * Get available payment methods (public endpoint)
     * Only returns active payment methods with public information
     */
    public function getPaymentGateways(): JsonResponse
    {
        $methods = PaymentMethod::where('active_status', 1)
            ->with('paymentMethodCredentials')
            ->get();

        $result = $methods->map(function ($method) {
            // Get credentials from related table
            $credentials = $method->paymentMethodCredentials->first()?->credentials ?? [];

            // Extract public key based on payment method
            $publishableKey = null;
            $methodLower = strtolower($method->method);

            if (str_contains($methodLower, 'stripe')) {
                $publishableKey = $credentials['publishable_key'] ?? null;
            } elseif (str_contains($methodLower, 'airwallex')) {
                $publishableKey = $credentials['client_id'] ?? null;
            }

            return [
                'id' => $method->id,
                'method' => $method->method,
                'logo' => $method->payment_method_logo,
                'key' => $publishableKey,
                'active' => $method->active_status,
            ];
        });

        return response()->json([
            'payment_gateways' => $result,
        ]);
    }

    /**
     * Get Google Maps API key for frontend
     */
    public function getMapConfig(): JsonResponse
    {
        $settings = GeneralSetting::where('category', 'google_maps_setting')->first();
        $payload = $settings?->payload ?? [];
        $apiKey = $payload['api_key'] ?? null;

        return response()->json([
            'api_key' => $apiKey,
            'enabled' => !empty($apiKey),
        ]);
    }

    /**
     * Create Airwallex payment intent for transportation booking
     */
    public function createPaymentIntent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|max:3',
            'booking_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $airwallexService = app(AirwallexService::class);

            $booking = TransportBooking::find($request->booking_id);
            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found',
                ], 404);
            }

            $merchantOrderId = $booking->booking_number;
            $returnUrl = '/transport-wizard/payment-success/' . $booking->id;

            $result = $airwallexService->createPaymentIntent(
                $request->amount,
                $request->currency,
                $merchantOrderId,
                $booking->id,
                $returnUrl
            );

            if (isset($result['error']) && $result['error']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to create payment intent',
                ], 400);
            }

            // Store intent ID on booking
            $booking->update(['payment_intent_id' => $result['id'] ?? null]);

            return response()->json([
                'success' => true,
                'intent_id' => $result['id'],
                'client_secret' => $result['client_secret'],
                'currency' => $result['currency'] ?? $request->currency,
                'mode' => $result['mode'] ?? 'demo',
            ]);
        } catch (\Exception $e) {
            Log::error('Transport payment intent creation failed', [
                'error' => $e->getMessage(),
                'booking_id' => $request->booking_id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment intent: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle Airwallex payment success callback
     */
    public function handlePaymentSuccess(Request $request, int $bookingId): JsonResponse
    {
        try {
            $booking = TransportBooking::find($bookingId);

            if (!$booking) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking not found',
                ], 404);
            }

            if ($booking->payment_status === 'paid') {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment already confirmed',
                    'booking' => $this->formatBookingResponse($booking),
                ]);
            }

            // Retrieve intent to verify payment
            $airwallexService = app(AirwallexService::class);
            $intent = $airwallexService->retrievePaymentIntent($booking->payment_intent_id);

            if (isset($intent['status']) && $intent['status'] === 'SUCCEEDED') {
                $booking->markAsPaid(
                    $intent['latest_payment_attempt']['payment_method']['type'] ?? 'Airwallex',
                    $intent['id']
                );

                // Generate OTP
                $otp = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $booking->update([
                    'otp' => $otp,
                    'status' => 'confirmed',
                ]);

                // Set user points for Transport Booking
                $pointsCredited = 0;

                if ($booking->currency === 'USD') {
                    $pointsCredited = (int) $booking->total_amount;
                } else {
                    $amountInPhp = $booking->total_amount;
                    $phpData = Currency::where('code', 'PHP')->first();

                    if ($booking->currency !== 'PHP') {
                        $currencyData = Currency::where('code', $booking->currency)->first();
                        if ($currencyData && $phpData && $currencyData->convert_rate > 0) {
                            $amountInUsd = $booking->total_amount / $currencyData->convert_rate;
                            $amountInPhp = $amountInUsd * $phpData->convert_rate;
                        }
                    }

                    if ($phpData && $phpData->currency_ratio > 0) {
                        $pointsCredited = (int)($amountInPhp / $phpData->currency_ratio);
                    }
                }

                if ($pointsCredited > 0) {
                    MasayaPointService::setPoints(auth()->user(), $pointsCredited, 'Points Credited for Transportation Booking');
                }

                try {
                    $this->sendBookingConfirmationEmail($booking, $otp);
                } catch (\Exception $th) {
                    Log::error('Transport email error: ' . $th->getMessage());
                    Log::error($th->getTraceAsString());
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment confirmed',
                    'booking' => $this->formatBookingResponse($booking->fresh()),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment not yet confirmed',
                'status' => $intent['status'] ?? 'unknown',
            ]);
        } catch (\Exception $e) {
            Log::error('Transport payment success handling failed', [
                'error' => $e->getMessage(),
                'booking_id' => $bookingId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment',
            ], 500);
        }
    }

    /**
     * Get all active vehicles
     */
    public function getVehicles(Request $request): JsonResponse
    {
        $query = TransportVehicle::with(['pricing', 'images', 'primaryImage'])
            ->active();

        // Filter by service type
        if ($request->has('service_type')) {
            if ($request->service_type === 'pickup_drop') {
                $query->forPickupDrop();
            } elseif ($request->service_type === 'car_hire') {
                $query->forCarHire();
            }
        }

        // Filter by vehicle type
        if ($request->has('vehicle_type')) {
            $query->where('vehicle_type', $request->vehicle_type);
        }

        // Filter by passenger capacity
        if ($request->has('min_capacity')) {
            $query->where('passenger_capacity', '>=', $request->min_capacity);
        }

        $vehicles = $query->get()->map(function ($vehicle) {
            return $this->formatVehicleResponse($vehicle);
        });

        return response()->json([
            'success' => true,
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Get vehicle details
     */
    public function getVehicle(int $id): JsonResponse
    {
        $vehicle = TransportVehicle::with(['pricing', 'images', 'primaryImage'])
            ->active()
            ->find($id);

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'vehicle' => $this->formatVehicleResponse($vehicle),
        ]);
    }

    /**
     * Check if location is within service area of any vehicle
     */
    public function checkServiceArea(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'vehicle_id' => 'nullable|exists:transport_vehicles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $lat = $request->latitude;
        $lng = $request->longitude;

        if ($request->has('vehicle_id')) {
            // Check for specific vehicle
            $vehicle = TransportVehicle::find($request->vehicle_id);
            $isWithinArea = $vehicle->isWithinServiceArea($lat, $lng);
            $distance = $vehicle->calculateDistance($lat, $lng);

            return response()->json([
                'success' => true,
                'within_service_area' => $isWithinArea,
                'distance_from_vehicle' => round($distance, 2),
                'service_radius' => $vehicle->service_radius_km,
                'message' => $isWithinArea
                    ? 'Location is within service area'
                    : "We don't serve this location yet",
            ]);
        }

        // Check if any vehicle can serve this location
        $vehicles = TransportVehicle::active()->get();
        $availableVehicles = [];

        foreach ($vehicles as $vehicle) {
            if ($vehicle->isWithinServiceArea($lat, $lng)) {
                $availableVehicles[] = [
                    'id' => $vehicle->id,
                    'name' => $vehicle->name,
                    'distance' => round($vehicle->calculateDistance($lat, $lng), 2),
                ];
            }
        }

        return response()->json([
            'success' => true,
            'within_service_area' => count($availableVehicles) > 0,
            'available_vehicles_count' => count($availableVehicles),
            'message' => count($availableVehicles) > 0
                ? 'Location is serviceable'
                : "We don't serve this location yet",
        ]);
    }

    /**
     * Calculate distance and price estimate
     */
    public function calculateEstimate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|in:pickup_drop,car_hire',
            'pickup_latitude' => 'required|numeric',
            'pickup_longitude' => 'required|numeric',
            'dropoff_latitude' => 'required_if:service_type,pickup_drop|numeric|nullable',
            'dropoff_longitude' => 'required_if:service_type,pickup_drop|numeric|nullable',
            'hire_duration_type' => 'required_if:service_type,car_hire|in:half_day,daily|nullable',
            'hire_duration_value' => 'required_if:service_type,car_hire|integer|min:1|nullable',
            'vehicle_id' => 'nullable|exists:transport_vehicles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $pickupLat = $request->pickup_latitude;
        $pickupLng = $request->pickup_longitude;

        // Get vehicles that can serve this location
        $vehiclesQuery = TransportVehicle::with('pricing')->active();

        if ($request->service_type === 'pickup_drop') {
            $vehiclesQuery->forPickupDrop();
        } else {
            $vehiclesQuery->forCarHire();
        }

        if ($request->has('vehicle_id')) {
            $vehiclesQuery->where('id', $request->vehicle_id);
        }

        $vehicles = $vehiclesQuery->get();
        $estimates = [];
        $masayaServices = app(MasayaServices::class);
        $currencyCode = session('currency', 'PHP');

        foreach ($vehicles as $vehicle) {
            // Check if pickup location is within service area
            if (!$vehicle->isWithinServiceArea($pickupLat, $pickupLng)) {
                continue;
            }

            $pricing = $vehicle->pricing;
            if (!$pricing) {
                continue;
            }

            $estimate = [
                'vehicle_id' => $vehicle->id,
                'vehicle_name' => $vehicle->name,
                'vehicle_type' => $vehicle->vehicle_type,
                'passenger_capacity' => $vehicle->passenger_capacity,
            ];

            if ($request->service_type === 'pickup_drop') {
                // Calculate distance using Google Maps or Haversine
                $distanceInfo = $this->mapsService->getDistanceMatrix(
                    $pickupLat,
                    $pickupLng,
                    $request->dropoff_latitude,
                    $request->dropoff_longitude
                );

                $distanceKm = $distanceInfo['distance_km'];
                $price = $pricing->calculatePickupDropPrice($distanceKm);
                $points = $pricing->calculatePickupDropPoints($distanceKm);

                $estimate['distance_km'] = $distanceKm;
                $estimate['distance_text'] = $distanceInfo['distance_text'];
                $estimate['duration_minutes'] = $distanceInfo['duration_minutes'];
                $estimate['duration_text'] = $distanceInfo['duration_text'];
                $estimate['base_fare'] = $masayaServices->convertValue($pricing->base_fare);
                $estimate['base_fare_points'] = $pricing->base_fare_points;
                $estimate['price_per_km'] = $masayaServices->convertValue($pricing->price_per_km);
                $estimate['total_fare'] = $masayaServices->convertValue($price);
                $estimate['total_points'] = round($points, 2);
                $estimate['estimated'] = $distanceInfo['estimated'];
            } else {
                // Car hire pricing
                $price = $pricing->calculateCarHirePrice(
                    $request->hire_duration_type,
                    $request->hire_duration_value
                );
                $points = $pricing->calculateCarHirePoints(
                    $request->hire_duration_type,
                    $request->hire_duration_value
                );

                $estimate['hire_duration_type'] = $request->hire_duration_type;
                $estimate['hire_duration_value'] = $request->hire_duration_value;
                $estimate['half_day_rate'] = $masayaServices->convertValue($pricing->half_day_rate);
                $estimate['full_day_rate'] = $masayaServices->convertValue($pricing->full_day_rate);
                $estimate['half_day_rate_points'] = $pricing->half_day_rate_points;
                $estimate['full_day_rate_points'] = $pricing->full_day_rate_points;
                $estimate['total_fare'] = $masayaServices->convertValue($price);
                $estimate['total_points'] = round($points, 2);
            }

            $estimate['currency'] = $currencyCode;
            $estimates[] = $estimate;
        }

        // Sort by price
        usort($estimates, fn($a, $b) => $a['total_fare'] <=> $b['total_fare']);

        return response()->json([
            'success' => true,
            'service_type' => $request->service_type,
            'estimates' => $estimates,
            'count' => count($estimates),
        ]);
    }

    /**
     * Get available vehicles for a specific date and time
     */
    public function getAvailableVehicles(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'service_type' => 'required|in:pickup_drop,car_hire',
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|date_format:H:i',
            'pickup_latitude' => 'required|numeric',
            'pickup_longitude' => 'required|numeric',
            'dropoff_latitude' => 'required_if:service_type,pickup_drop|numeric|nullable',
            'dropoff_longitude' => 'required_if:service_type,pickup_drop|numeric|nullable',
            'hire_duration_type' => 'required_if:service_type,car_hire|in:half_day,daily|nullable',
            'hire_duration_value' => 'required_if:service_type,car_hire|integer|min:1|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $vehiclesQuery = TransportVehicle::with(['pricing', 'primaryImage'])->active();

        if ($request->service_type === 'pickup_drop') {
            $vehiclesQuery->forPickupDrop();
        } else {
            $vehiclesQuery->forCarHire();
        }

        $vehicles = $vehiclesQuery->get();
        $availableVehicles = [];

        $pickupLat = $request->pickup_latitude;
        $pickupLng = $request->pickup_longitude;
        $pickupDate = $request->pickup_date;
        $pickupTime = $request->pickup_time;

        $masayaServices = app(MasayaServices::class);
        $currencyCode = session('currency', 'PHP');

        // Calculate end time for car hire
        $endTime = null;
        if ($request->service_type === 'car_hire') {
            $hours = match ($request->hire_duration_type) {
                'half_day' => $request->hire_duration_value * 4,
                'daily' => $request->hire_duration_value * 8,
                default => 1,
            };
            $endTime = date('H:i', strtotime($pickupTime) + ($hours * 3600));
        }

        foreach ($vehicles as $vehicle) {
            // Check service area
            if (!$vehicle->isWithinServiceArea($pickupLat, $pickupLng)) {
                continue;
            }

            // Check availability
            if (!$vehicle->isAvailable($pickupDate, $pickupTime, $endTime)) {
                continue;
            }

            $pricing = $vehicle->pricing;
            if (!$pricing) {
                continue;
            }

            $vehicleData = $this->formatVehicleResponse($vehicle);

            // Add pricing estimate
            if ($request->service_type === 'pickup_drop' && $request->dropoff_latitude) {
                $distanceInfo = $this->mapsService->getDistanceMatrix(
                    $pickupLat,
                    $pickupLng,
                    $request->dropoff_latitude,
                    $request->dropoff_longitude
                );

                $vehicleData['estimate'] = [
                    'distance_km' => $distanceInfo['distance_km'],
                    'duration_minutes' => $distanceInfo['duration_minutes'],
                    'total_fare' => $masayaServices->convertValue($pricing->calculatePickupDropPrice($distanceInfo['distance_km'])),
                    'total_points' => round($pricing->calculatePickupDropPoints($distanceInfo['distance_km']), 2),
                    'currency' => $currencyCode,
                ];
            } elseif ($request->service_type === 'car_hire') {
                $vehicleData['estimate'] = [
                    'total_fare' => $masayaServices->convertValue($pricing->calculateCarHirePrice(
                        $request->hire_duration_type,
                        $request->hire_duration_value
                    )),
                    'total_points' => round($pricing->calculateCarHirePoints(
                        $request->hire_duration_type,
                        $request->hire_duration_value
                    ), 2),
                    'currency' => $currencyCode,
                ];
            }

            $availableVehicles[] = $vehicleData;
        }

        // Sort by price
        usort(
            $availableVehicles,
            fn($a, $b) => ($a['estimate']['total_fare'] ?? 0) <=> ($b['estimate']['total_fare'] ?? 0)
        );

        return response()->json([
            'success' => true,
            'vehicles' => $availableVehicles,
            'count' => count($availableVehicles),
        ]);
    }

    /**
     * Create a booking
     */
    public function createBooking(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            // Customer info
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_country_code' => 'nullable|string|max:10',

            // Service details
            'service_type' => 'required|in:pickup_drop,car_hire',
            'vehicle_id' => 'required|exists:transport_vehicles,id',

            // Pickup location
            'pickup_address' => 'required|string|max:500',
            'pickup_latitude' => 'required|numeric',
            'pickup_longitude' => 'required|numeric',

            // Dropoff location (for pickup_drop)
            'dropoff_address' => 'required_if:service_type,pickup_drop|string|max:500|nullable',
            'dropoff_latitude' => 'required_if:service_type,pickup_drop|numeric|nullable',
            'dropoff_longitude' => 'required_if:service_type,pickup_drop|numeric|nullable',

            // Schedule
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|date_format:H:i',
            'schedule_now' => 'boolean',

            // Car hire duration
            'hire_duration_type' => 'required_if:service_type,car_hire|in:half_day,daily|nullable',
            'hire_duration_value' => 'required_if:service_type,car_hire|integer|min:1|nullable',

            // Optional
            'special_request' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $vehicle = TransportVehicle::with('pricing')->find($request->vehicle_id);

            // Verify service area
            if (!$vehicle->isWithinServiceArea($request->pickup_latitude, $request->pickup_longitude)) {
                return response()->json([
                    'success' => false,
                    'message' => "We don't serve this location yet",
                ], 400);
            }

            // Calculate end time for car hire
            $endTime = null;
            if ($request->service_type === 'car_hire') {
                $hours = match ($request->hire_duration_type) {
                    'half_day' => $request->hire_duration_value * ($vehicle->pricing->half_day_hours ?? 4),
                    'daily' => $request->hire_duration_value * ($vehicle->pricing->full_day_hours ?? 8),
                    default => 1,
                };
                $endTime = date('Y-m-d H:i:s', strtotime($request->pickup_date . ' ' . $request->pickup_time) + ($hours * 3600));
            }

            // Check availability
            if (!$vehicle->isAvailable($request->pickup_date, $request->pickup_time, $endTime ? date('H:i', strtotime($endTime)) : null)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vehicle is not available for the selected time',
                ], 400);
            }

            // Calculate pricing
            $pricing = $vehicle->pricing;

            $masayaServices = app(MasayaServices::class);
            $currencyCode = session('currency', 'PHP');

            $baseFare = 0;
            $distanceFare = 0;
            $durationFare = 0;
            $distanceKm = null;
            $durationMinutes = null;

            if ($request->service_type === 'pickup_drop') {
                $distanceInfo = $this->mapsService->getDistanceMatrix(
                    $request->pickup_latitude,
                    $request->pickup_longitude,
                    $request->dropoff_latitude,
                    $request->dropoff_longitude
                );

                $distanceKm = $distanceInfo['distance_km'];
                $durationMinutes = $distanceInfo['duration_minutes'];
                $baseFare = $masayaServices->convertValue($pricing->base_fare);
                $distanceFare = $masayaServices->convertValue($distanceKm * $pricing->price_per_km);
            } else {
                $durationFare = $masayaServices->convertValue($pricing->calculateCarHirePrice(
                    $request->hire_duration_type,
                    $request->hire_duration_value
                ));
            }

            $totalAmount = $baseFare + $distanceFare + $durationFare;

            // Create booking
            $booking = TransportBooking::create([
                'vehicle_id' => $vehicle->id,
                'user_id' => Auth::id(),
                'service_type' => $request->service_type,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_country_code' => $request->customer_country_code,
                'pickup_address' => $request->pickup_address,
                'pickup_latitude' => $request->pickup_latitude,
                'pickup_longitude' => $request->pickup_longitude,
                'dropoff_address' => $request->dropoff_address,
                'dropoff_latitude' => $request->dropoff_latitude,
                'dropoff_longitude' => $request->dropoff_longitude,
                'pickup_date' => $request->pickup_date,
                'pickup_time' => $request->pickup_time,
                'schedule_now' => $request->schedule_now ?? false,
                'hire_duration_type' => $request->hire_duration_type,
                'hire_duration_value' => $request->hire_duration_value,
                'hire_end_time' => $endTime,
                'distance_km' => $distanceKm,
                'estimated_duration_minutes' => $durationMinutes,
                'base_fare' => $baseFare,
                'distance_fare' => $distanceFare,
                'duration_fare' => $durationFare,
                'total_amount' => $totalAmount,
                'currency' => $currencyCode,
                'special_request' => $request->special_request,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'booking' => [
                    'id' => $booking->id,
                    'booking_number' => $booking->booking_number,
                    'total_amount' => $booking->total_amount,
                    'currency' => $booking->currency,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transport booking creation error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking',
            ], 500);
        }
    }

    /**
     * Get booking details
     */
    public function getBooking(int $id): JsonResponse
    {
        $booking = TransportBooking::with(['vehicle.primaryImage', 'vehicle.pricing'])
            ->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'booking' => $this->formatBookingResponse($booking),
        ]);
    }

    /**
     * Process payment for booking
     */
    public function processPayment(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $booking = TransportBooking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        if ($booking->isPaid()) {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already paid',
            ], 400);
        }

        // Payment processing logic will be handled by existing payment gateway
        // For now, return booking info for payment processing
        return response()->json([
            'success' => true,
            'booking_id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'amount' => $booking->total_amount,
            'currency' => $booking->currency,
            'payment_method' => $request->payment_method,
        ]);
    }

    /**
     * Confirm payment (callback from payment gateway)
     */
    public function confirmPayment(Request $request, int $id): JsonResponse
    {
        $booking = TransportBooking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found',
            ], 404);
        }

        // Normalize payment method check (handle 'Masaya Points' vs 'masaya_points')
        $method = strtolower($request->payment_method ?? '');
        if (str_contains($method, 'masaya') && str_contains($method, 'point')) {
            try {
                // Determine points cost
                $pricing = $booking->vehicle->pricing;

                $pointsCost = 0;
                if ($booking->service_type === 'pickup_drop') {
                    $pointsCost = $pricing->calculatePickupDropPoints($booking->distance_km ?? 0);
                } else {
                    $pointsCost = $pricing->calculateCarHirePoints(
                        $booking->hire_duration_type,
                        $booking->hire_duration_value
                    );
                }

                // Deduct points
                $deducted = MasayaPointService::deductPoints(
                    auth()->user(),
                    $pointsCost,
                    "Payment for Transport Booking #" . $booking->booking_number
                );

                if (!$deducted) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient Masaya Points balance',
                    ], 400);
                }

                // Update booking to reflect points payment
                $booking->update([
                    'total_amount' => $pointsCost,
                    'currency' => 'POINTS',
                ]);
            } catch (\Exception $e) {
                Log::error('Masaya Points payment error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to process Masaya Points payment',
                ], 500);
            }
        }

        if (!$booking->otp) {
            $otp = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $booking->update(['otp' => $otp]);
        } else {
            $otp = $booking->otp;
        }

        $booking->markAsPaid(
            $request->payment_method ?? 'Unknown',
            $request->payment_reference ?? null
        );

        try {
            $this->sendBookingConfirmationEmail($booking, $otp);
        } catch (\Exception $th) {
            Log::error('Transport email error (generic confirm): ' . $th->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment confirmed',
            'booking' => $this->formatBookingResponse($booking->fresh()),
        ]);
    }

    /**
     * Send booking confirmation email
     */
    private function sendBookingConfirmationEmail(TransportBooking $booking, string $otp): void
    {
        $encryptedRef = \Illuminate\Support\Facades\Crypt::encryptString($booking->booking_number);
        $verificationUrl = url('/transport/verify?ref=' . $encryptedRef);
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($verificationUrl);

        $nameParts = explode(' ', trim($booking->customer_name), 2);
        $firstName = $nameParts[0] ?? 'Valued';
        $lastName = $nameParts[1] ?? 'Customer';

        // Format amount string based on payment method
        $paymentMethod = $booking->payment_method ?? 'N/A';
        $amountDisplay = number_format($booking->total_amount, 2) . ' ' . $booking->currency;

        if (stripos($paymentMethod, 'masaya points') !== false) {
            // Remove decimals for points usually, or keep them if points can be fractional
            $amountDisplay = number_format($booking->total_amount, 0) . ' Masaya Points';
        }

        $emailData = [
            'first_name'         => $firstName,
            'last_name'          => $lastName,
            'customer_name'      => $booking->customer_name,
            'transaction_id'     => $booking->booking_number,
            'transaction_number' => $booking->booking_number,
            'amount_paid'        => $amountDisplay,
            'total_amount_paid'  => $amountDisplay,
            'currency'           => $booking->currency,
            'currency_code'      => $booking->currency,
            'payment_method'     => $paymentMethod,
            'paymentMethod'      => $paymentMethod,
            'special_requests'   => $booking->special_request ?? '',
            'reservation_date'   => $booking->pickup_date->format('F j, Y'),
            'reservation_time'   => $booking->pickup_time,
            'vehicle_name'       => $booking->vehicle->name ?? 'Assigned Vehicle',
            'plate_number'       => $booking->vehicle->plate_number ?? '',
            'pickup_location'    => $booking->pickup_address,
            'dropoff_location'   => $booking->dropoff_address ?? 'N/A',
            'pickup_datetime'    => $booking->pickup_date->format('M d, Y') . ' ' . $booking->pickup_time,
            'otp'                => $otp,
            'qr_code'            => $qrCodeUrl,
        ];


        $user = $booking->user;


        try {
            Mail::to($booking->customer_email)->send(
                new DynamicEmail('transport-booking-confirmation', $emailData, $user)
            );
            Log::info('Transport confirmation email sent successfully');
        } catch (\Throwable $th) {
            Log::info('Transport confirmation email failed to send: ' . $th->getMessage());
        }

        try {
            Mail::to('masayalibrary@gmail.com')->send(
                new DynamicEmail('admin-transport-confirmation', $emailData, $user)
            );
            Log::info('Admin transport confirmation email sent successfully');
        } catch (\Throwable $th) {
            Log::info('Admin transport confirmation email failed to send: ' . $th->getMessage());
        }
    }

    /**
     * Format vehicle response
     */
    protected function formatVehicleResponse(TransportVehicle $vehicle): array
    {
        $primaryImage = $vehicle->primaryImage ?? $vehicle->images->first();

        return [
            'id' => $vehicle->id,
            'name' => (new \App\Services\MasayaServices)->translate($vehicle->name),
            'vehicle_type' => (new \App\Services\MasayaServices)->translate($vehicle->vehicle_type),
            'brand' => (new \App\Services\MasayaServices)->translate($vehicle->brand),
            'model' => (new \App\Services\MasayaServices)->translate($vehicle->model),
            'passenger_capacity' => $vehicle->passenger_capacity,
            'luggage_capacity' => $vehicle->luggage_capacity,
            'description' => (new \App\Services\MasayaServices)->translate($vehicle->description),
            'image' => $primaryImage ? getImageResource($primaryImage->image_path) : null,
            'parked_address' => $vehicle->parked_address,
            'service_radius_km' => $vehicle->service_radius_km,
            'available_for_pickup_drop' => $vehicle->available_for_pickup_drop,
            'available_for_car_hire' => $vehicle->available_for_car_hire,
            'pricing' => $vehicle->pricing ? [
                'price_per_km' => $vehicle->pricing->price_per_km,
                'base_fare' => $vehicle->pricing->base_fare,
                'hourly_rate' => $vehicle->pricing->hourly_rate,
                'half_day_rate' => $vehicle->pricing->half_day_rate,
                'full_day_rate' => $vehicle->pricing->full_day_rate,
                'half_day_hours' => $vehicle->pricing->half_day_hours,
                'full_day_hours' => $vehicle->pricing->full_day_hours,
                'currency' => $vehicle->pricing->currency,
            ] : null,
        ];
    }

    /**
     * Format booking response
     */
    protected function formatBookingResponse(TransportBooking $booking): array
    {
        return [
            'id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'service_type' => $booking->service_type,
            'status' => $booking->status,
            'payment_status' => $booking->payment_status,
            'customer' => [
                'name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'phone' => $booking->customer_phone,
            ],
            'pickup' => [
                'address' => $booking->pickup_address,
                'latitude' => $booking->pickup_latitude,
                'longitude' => $booking->pickup_longitude,
                'date' => $booking->pickup_date->format('Y-m-d'),
                'time' => $booking->pickup_time,
            ],
            'dropoff' => $booking->isPickupDrop() ? [
                'address' => $booking->dropoff_address,
                'latitude' => $booking->dropoff_latitude,
                'longitude' => $booking->dropoff_longitude,
            ] : null,
            'hire_details' => $booking->isCarHire() ? [
                'duration_type' => $booking->hire_duration_type,
                'duration_value' => $booking->hire_duration_value,
                'end_time' => $booking->hire_end_time?->format('Y-m-d H:i'),
            ] : null,
            'trip_details' => [
                'distance_km' => $booking->distance_km,
                'duration_minutes' => $booking->estimated_duration_minutes,
            ],
            'pricing' => [
                'base_fare' => $booking->base_fare,
                'distance_fare' => $booking->distance_fare,
                'duration_fare' => $booking->duration_fare,
                'taxes_fees' => $booking->taxes_fees,
                'discount' => $booking->discount,
                'total_amount' => $booking->total_amount,
                'currency' => $booking->currency,
            ],
            'vehicle' => $booking->vehicle ? [
                'id' => $booking->vehicle->id,
                'name' => $booking->vehicle->name,
                'type' => $booking->vehicle->vehicle_type,
                'image' => $booking->vehicle->primaryImage
                    ? getImageResource($booking->vehicle->primaryImage->image_path)
                    : null,
            ] : null,
            'special_request' => $booking->special_request,
            'created_at' => $booking->created_at->toISOString(),
        ];
    }
}
