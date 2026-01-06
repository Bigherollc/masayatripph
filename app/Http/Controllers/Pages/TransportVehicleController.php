<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TransportVehicle;
use App\Models\TransportVehiclePricing;
use App\Models\TransportVehicleImage;
use App\Models\TransportBooking;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Modules\Preference\Models\Currency;

class TransportVehicleController extends Controller
{
    /**
     * Display a listing of all transport vehicles.
     */
    public function index()
    {
        try {
            $vehicles = TransportVehicle::with(['pricing', 'images'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Get Google Maps API Key for settings display
            $mapSettings = GeneralSetting::where('category', 'google_maps_setting')->first();
            $googleMapsApiKey = $mapSettings?->payload['api_key'] ?? '';

            return view('transportVehicle.index', [
                'pageType' => 'withHeader',
                'vehicles' => $vehicles,
                'googleMapsApiKey' => $googleMapsApiKey,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        try {
            // Get Google Maps API Key for map integration
            $mapSettings = GeneralSetting::where('category', 'google_maps_setting')->first();
            $googleMapsApiKey = $mapSettings?->payload['api_key'] ?? '';

            return view('transportVehicle.create', [
                'pageType' => 'withHeader',
                'googleMapsApiKey' => $googleMapsApiKey,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Store a newly created vehicle.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'vehicle_type' => 'required|in:sedan,suv,van,luxury,minibus',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'plate_number' => 'nullable|string|max:50',
            'drivers_code' => 'required|string|max:50|unique:transport_vehicles,drivers_code',
            'passenger_capacity' => 'required|integer|min:1|max:50',
            'luggage_capacity' => 'required|integer|min:0|max:20',
            'description' => 'nullable|string',
            'parked_address' => 'required|string|max:500',
            'parked_latitude' => 'required|numeric|between:-90,90',
            'parked_longitude' => 'required|numeric|between:-180,180',
            'service_radius_km' => 'required|integer|min:1|max:500',
            'available_for_pickup_drop' => 'boolean',
            'available_for_car_hire' => 'boolean',
            'is_active' => 'boolean',
            // Pricing
            'price_per_km' => 'nullable|numeric|min:0',
            'price_per_km_points' => 'nullable|numeric|min:0',
            'base_fare' => 'nullable|numeric|min:0',
            'base_fare_points' => 'nullable|numeric|min:0',
            'half_day_rate' => 'nullable|numeric|min:0',
            'half_day_rate_points' => 'nullable|numeric|min:0',
            'full_day_rate' => 'nullable|numeric|min:0',
            'full_day_rate_points' => 'nullable|numeric|min:0',
            // Images
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->with([
                'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }

        try {
            DB::beginTransaction();

            // Create vehicle
            $vehicle = TransportVehicle::create([
                'name' => $request->input('name'),
                'vehicle_type' => $request->input('vehicle_type'),
                'brand' => $request->input('brand'),
                'model' => $request->input('model'),
                'plate_number' => $request->input('plate_number'),
                'drivers_code' => $request->input('drivers_code'),
                'passenger_capacity' => $request->input('passenger_capacity', 4),
                'luggage_capacity' => $request->input('luggage_capacity', 2),
                'description' => $request->input('description'),
                'parked_address' => $request->input('parked_address'),
                'parked_latitude' => $request->input('parked_latitude'),
                'parked_longitude' => $request->input('parked_longitude'),
                'service_radius_km' => $request->input('service_radius_km', 30),
                'available_for_pickup_drop' => $request->boolean('available_for_pickup_drop', true),
                'available_for_car_hire' => $request->boolean('available_for_car_hire', true),
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Create pricing
            TransportVehiclePricing::create([
                'vehicle_id' => $vehicle->id,
                'price_per_km' => $request->input('price_per_km', 0),
                'price_per_km_points' => $request->input('price_per_km_points', 0),
                'base_fare' => $request->input('base_fare', 0),
                'base_fare_points' => $request->input('base_fare_points', 0),
                'half_day_rate' => $request->input('half_day_rate', 0),
                'half_day_rate_points' => $request->input('half_day_rate_points', 0),
                'full_day_rate' => $request->input('full_day_rate', 0),
                'full_day_rate_points' => $request->input('full_day_rate_points', 0),
            ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $isPrimary = true;
                foreach ($request->file('images') as $image) {
                    $path = $image->store('transport_vehicles', 'public');
                    TransportVehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_path' => $path,
                        'is_primary' => $isPrimary,
                    ]);
                    $isPrimary = false;
                }
            }

            DB::commit();

            return redirect('/transportVehicle')->with([
                'response' => ['message' => 'Vehicle created successfully!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }

    /**
     * Show the form for editing a vehicle.
     */
    public function show($id)
    {
        try {
            $vehicle = TransportVehicle::with(['pricing', 'images'])->findOrFail($id);

            // Get Google Maps API Key for map integration
            $mapSettings = GeneralSetting::where('category', 'google_maps_setting')->first();
            $googleMapsApiKey = $mapSettings?->payload['api_key'] ?? '';

            return view('transportVehicle.edit', [
                'pageType' => 'withHeader',
                'vehicle' => $vehicle,
                'googleMapsApiKey' => $googleMapsApiKey,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Update a vehicle.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'vehicle_type' => 'required|in:sedan,suv,van,luxury,minibus',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'plate_number' => 'nullable|string|max:50',
            'drivers_code' => 'required|string|max:50|unique:transport_vehicles,drivers_code,' . $id,
            'passenger_capacity' => 'required|integer|min:1|max:50',
            'luggage_capacity' => 'required|integer|min:0|max:20',
            'description' => 'nullable|string',
            'parked_address' => 'required|string|max:500',
            'parked_latitude' => 'required|numeric|between:-90,90',
            'parked_longitude' => 'required|numeric|between:-180,180',
            'service_radius_km' => 'required|integer|min:1|max:500',
            'available_for_pickup_drop' => 'boolean',
            'available_for_car_hire' => 'boolean',
            'is_active' => 'boolean',
            // Pricing
            'price_per_km' => 'nullable|numeric|min:0',
            'price_per_km_points' => 'nullable|numeric|min:0',
            'base_fare' => 'nullable|numeric|min:0',
            'base_fare_points' => 'nullable|numeric|min:0',
            'half_day_rate' => 'nullable|numeric|min:0',
            'half_day_rate_points' => 'nullable|numeric|min:0',
            'full_day_rate' => 'nullable|numeric|min:0',
            'full_day_rate_points' => 'nullable|numeric|min:0',
            // Images
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withInput()->with([
                'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }

        try {
            DB::beginTransaction();

            $vehicle = TransportVehicle::findOrFail($id);

            // Update vehicle
            $vehicle->update([
                'name' => $request->input('name'),
                'vehicle_type' => $request->input('vehicle_type'),
                'brand' => $request->input('brand'),
                'model' => $request->input('model'),
                'plate_number' => $request->input('plate_number'),
                'drivers_code' => $request->input('drivers_code'),
                'passenger_capacity' => $request->input('passenger_capacity', 4),
                'luggage_capacity' => $request->input('luggage_capacity', 2),
                'description' => $request->input('description'),
                'parked_address' => $request->input('parked_address'),
                'parked_latitude' => $request->input('parked_latitude'),
                'parked_longitude' => $request->input('parked_longitude'),
                'service_radius_km' => $request->input('service_radius_km', 30),
                'available_for_pickup_drop' => $request->boolean('available_for_pickup_drop', true),
                'available_for_car_hire' => $request->boolean('available_for_car_hire', true),
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Update pricing
            $vehicle->pricing()->updateOrCreate(
                ['vehicle_id' => $vehicle->id],
                [
                    'price_per_km' => $request->input('price_per_km', 0),
                    'price_per_km_points' => $request->input('price_per_km_points', 0),
                    'base_fare' => $request->input('base_fare', 0),
                    'base_fare_points' => $request->input('base_fare_points', 0),
                    'half_day_rate' => $request->input('half_day_rate', 0),
                    'half_day_rate_points' => $request->input('half_day_rate_points', 0),
                    'full_day_rate' => $request->input('full_day_rate', 0),
                    'full_day_rate_points' => $request->input('full_day_rate_points', 0),
                ]
            );

            // Handle deleted images
            if ($request->has('delete_images')) {
                $deleteIds = $request->input('delete_images');
                $imagesToDelete = TransportVehicleImage::whereIn('id', $deleteIds)
                    ->where('vehicle_id', $vehicle->id)
                    ->get();

                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }

            // Handle new image uploads
            if ($request->hasFile('images')) {
                $hasImages = $vehicle->images()->count() > 0;
                foreach ($request->file('images') as $image) {
                    $path = $image->store('transport_vehicles', 'public');
                    TransportVehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_path' => $path,
                        'is_primary' => !$hasImages,
                    ]);
                    $hasImages = true;
                }
            }

            // Set primary image if specified
            if ($request->has('primary_image_id')) {
                $vehicle->images()->update(['is_primary' => false]);
                $vehicle->images()->where('id', $request->input('primary_image_id'))->update(['is_primary' => true]);
            }

            DB::commit();

            return redirect('/transportVehicle')->with([
                'response' => ['message' => 'Vehicle updated successfully!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }

    /**
     * Toggle vehicle active status.
     */
    public function toggleStatus($id)
    {
        try {
            $vehicle = TransportVehicle::findOrFail($id);
            $vehicle->is_active = !$vehicle->is_active;
            $vehicle->save();

            return redirect()->back()->with([
                'response' => ['message' => $vehicle->is_active ? 'Vehicle activated!' : 'Vehicle deactivated!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }

    /**
     * Delete a vehicle (soft delete).
     */
    public function destroy($id)
    {
        try {
            $vehicle = TransportVehicle::findOrFail($id);

            // Check for active bookings
            $activeBookings = TransportBooking::where('transport_vehicle_id', $id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();

            if ($activeBookings > 0) {
                return redirect()->back()->with([
                    'response' => ['errors' => ['Cannot delete vehicle with active bookings.'], 'message' => 'Error'],
                    'pageType' => 'withHeader',
                ]);
            }

            // Soft delete the vehicle
            $vehicle->delete();

            return redirect('/transportVehicle')->with([
                'response' => ['message' => 'Vehicle deleted successfully!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }

    /**
     * Update Google Maps API Key.
     */
    public function updateGoogleMapsKey(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'google_maps_api_key' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with([
                'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }

        try {
            GeneralSetting::updateOrCreate(
                ['category' => 'google_maps_setting'],
                ['payload' => ['api_key' => $request->input('google_maps_api_key')]]
            );

            return redirect()->back()->with([
                'response' => ['message' => 'Google Maps API Key updated successfully!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }

    /**
     * Display bookings for a specific vehicle.
     */
    public function bookings($id)
    {
        try {
            $vehicle = TransportVehicle::findOrFail($id);
            $bookings = TransportBooking::where('transport_vehicle_id', $id)
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            return view('transportVehicle.bookings', [
                'pageType' => 'withHeader',
                'vehicle' => $vehicle,
                'bookings' => $bookings,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Display all transport bookings.
     */
    public function allBookings(Request $request)
    {
        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate   = date('m/d/Y', strtotime('sunday this week'));
        } else {
            [$startDate, $endDate] = explode(' - ', $request->input('dates'));
        }

        $start = Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay();
        $end   = Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay();

        $dateRange = $startDate . ' - ' . $endDate;

        $query = TransportBooking::with('vehicle')
            ->orderBy('created_at', 'desc');

        if ($request->has('filterBy') && $request->get('filterBy') !== 'all' && $request->get('filterBy') != null) {
            if ($request->get('filterBy') === 'bookingDate') {
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($request->get('filterBy') === 'travelDate') {
                $query->whereBetween('pickup_date', [$start, $end]);
            }
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if (in_array($request->status, ['paid', 'unpaid'])) {
                $paymentStatus = [
                    'paid'   => 'paid',
                    'unpaid' => 'pending',
                ];
                $query->where('payment_status', $paymentStatus[$request->status]);
            } else {
                $query->where('status', $request->status);
            }
        }

        $bookings = $query->paginate($request->get('perPage', 10));
        $currencies = Currency::get();

        return view('transportVehicle.allBookings', [
            'pageType'  => 'withHeader',
            'bookings'  => $bookings,
            'dateRange' => $dateRange,
            'currencies' => $currencies,
        ]);
    }


    /**
     * Update booking status.
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with([
                'response' => ['errors' => [$validator->messages()->all()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }

        try {
            $booking = TransportBooking::findOrFail($id);
            $booking->status = $request->input('status');
            $booking->save();

            return redirect()->back()->with([
                'response' => ['message' => 'Booking status updated successfully!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'response' => ['errors' => [$e->getMessage()], 'message' => 'Error'],
                'pageType' => 'withHeader',
            ]);
        }
    }


    public function exportData(Request $request)
    {
        $fileName = 'transport_bookings_' . now()->format('Y_m_d_His') . '.csv';

        $headers = [
            "Content-Type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $columns = [
            'SI',
            'Booking Number',
            'Customer Name',
            'Customer Email',
            'Customer Phone',
            'Vehicle',
            'Service Type',
            'Service Details',
            'Pickup Date',
            'Pickup Time',
            'Currency',
            'Amount',
            'Payment Status',
            'Booking Status',
            'Created At',
        ];

        $bookings = TransportBooking::with('vehicle')
            ->orderBy('id', 'desc')
            ->get();

        if ($bookings->isEmpty()) {
            return back()->with('errors', 'No transport bookings found to export.');
        }

        $callback = function () use ($bookings, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 1;
            foreach ($bookings as $booking) {

                // Service details
                if ($booking->service_type === 'car_hire') {
                    $serviceDetails = ucfirst($booking->hire_type) . ' - ' .
                        $booking->hire_duration . ' ' .
                        ($booking->hire_type === 'hourly' ? 'hrs' : 'days');
                } else {
                    $serviceDetails = number_format($booking->distance_km, 1) . ' km';
                }

                fputcsv($file, [
                    $i++,
                    $booking->booking_number,
                    $booking->customer_name,
                    $booking->customer_email,
                    $booking->customer_phone,
                    $booking->vehicle
                        ? $booking->vehicle->name . ' (' . $booking->vehicle->brand . ' ' . $booking->vehicle->model . ')'
                        : 'N/A',
                    $booking->service_type === 'pickup_drop' ? 'Pickup & Drop' : 'Car Hire',
                    $serviceDetails,
                    Carbon::parse($booking->pickup_date)->format('M d, Y'),
                    $booking->pickup_time,
                    $booking->currency,
                    number_format($booking->total_amount, 2),
                    ucfirst($booking->payment_status),
                    ucfirst(str_replace('_', ' ', $booking->status)),
                    $booking->created_at->format('M d, Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
