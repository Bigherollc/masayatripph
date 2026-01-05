<?php

namespace Modules\Bookings\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class TransportBookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $status = $this->determineStatus();

        return [
            'id' => Crypt::encryptString($this->id),
            'transaction_no' => $this->booking_number,
            'payment_reference_no' => $this->payment_reference,
            'unit_price' => $this->base_fare,
            'total_price' => $this->total_amount,
            'amount_paid' => $this->payment_status === 'paid' ? $this->total_amount : 0,
            'masaya_points' => $this->payment_method === 'Masaya Points' ? $this->total_amount : 0,
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'order_date' => Carbon::parse($this->created_at)->format('d M Y'),
            'special_request' => $this->special_request,
            'status' => $status,
            'type' => 'Transportation',
            'pickup_location' => $this->pickup_address,
            'dropoff_location' => $this->dropoff_address,
            'pickup_date' => $this->pickup_date ? $this->pickup_date->format('d M Y') : null,
            'pickup_time' => $this->pickup_time,
            'dropoff_date' => $this->hire_end_time ? $this->hire_end_time->format('d M Y') : null,
            'dropoff_time' => $this->hire_end_time ? $this->hire_end_time->format('g:i a') : null,
            'service_type' => ucwords(str_replace('_', ' ', $this->service_type)),
            'guests' => [],
            'cancellation_reason' => $this->cancellation_reason,
            'created_at' => $this->created_at,
            'plate_number' => $this->vehicle ? $this->vehicle->plate_number : 'N/A',
            'driver_name' => 'N/A',
            'driver_email' => 'N/A',
            'driver_phone' => 'N/A',
            'transaction' => $this->getUnifiedData()
        ];
    }

    private function determineStatus()
    {
        if ($this->status === 'cancelled') {
            return 'Cancelled';
        }

        // Combine date and time to check if completed
        $pickupDateTime = Carbon::parse($this->pickup_date->format('Y-m-d') . ' ' . $this->pickup_time);

        if ($pickupDateTime->isPast()) {
            return 'Completed';
        }

        return 'Upcoming';
    }

    private function getUnifiedData()
    {
        $vehicle = $this->vehicle;
        $image = null;

        if ($vehicle) {
            // Assuming image is stored as relative path
            $image = $vehicle->image ? url('storage/' . $vehicle->image) : null;

            // If main image not set, try to get from images relation if loaded (optional)
            if (!$image && $vehicle->relationLoaded('images') && $vehicle->images->count() > 0) {
                $image = url('storage/' . $vehicle->images->first()->image_path);
            }
        }

        return [
            'booking_type' => 'transport',
            'title' => $vehicle ? $vehicle->name : 'Transportation Service',
            'city' => explode(',', $this->pickup_address)[0] ?? null,
            'country' => explode(',', $this->pickup_address)[1] ?? null,
            'quantity' => 1,
            'image' => $image,
            'location' => [
                'address' => $this->pickup_address,
                'latitude' => (float) $this->pickup_latitude,
                'longitude' => (float) $this->pickup_longitude,
            ],
            'booking_date' => $this->pickup_date ? $this->pickup_date->format('D M d, Y') : null,
            'customer_details' => [
                'name' => $this->customer_name,
                'email' => $this->customer_email,
                'phone' => $this->customer_phone,
            ],
            'details' => [
                'vehicle_name' => $vehicle ? $vehicle->name : 'N/A',
                'vehicle_brand' => $vehicle ? $vehicle->brand : 'N/A',
                'vehicle_model' => $vehicle ? $vehicle->model : 'N/A',
                'plate_number' => $vehicle ? $vehicle->plate_number : 'N/A',
                'service_type' => $this->service_type,
                'pickup_time' => $this->pickup_time,
                'dropoff_address' => $this->dropoff_address,
                'distance_km' => $this->distance_km,
                'duration' => $this->duration_display
            ],
            'driver_name' => null,
            'driver_email' => null,
            'driver_phone' => null,
        ];
    }
}
