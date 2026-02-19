<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;
use App\Models\DriverLocation;
use App\Models\Order;
use App\Events\DriverLocationUpdated;

class LocationController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'accuracy' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();
        $driver = Driver::where('user_id', $user->id)->firstOrFail();

        // Get active delivery
        $activeOrder = Order::where('driver_id', $user->id)
            ->where('status', 'on_delivery')
            ->first();

        // Save location to database
        $location = DriverLocation::create([
            'driver_id' => $driver->id,
            'order_id' => $activeOrder ? $activeOrder->id : null,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'speed' => $request->speed,
            'heading' => $request->heading,
            'accuracy' => $request->accuracy,
            'recorded_at' => now(),
        ]);

        // Update driver current location
        $driver->update([
            'current_latitude' => $request->latitude,
            'current_longitude' => $request->longitude,
            'last_location_update' => now(),
        ]);

        // Calculate ETA if there's active order
        $eta = null;
        if ($activeOrder) {
            $eta = $this->calculateETA(
                $request->latitude,
                $request->longitude,
                $activeOrder->delivery_latitude,
                $activeOrder->delivery_longitude,
                $request->speed
            );

            // Update order estimated delivery
            $activeOrder->update([
                'estimated_delivery' => now()->addMinutes($eta)
            ]);

            // Broadcast location update to customer
            broadcast(new DriverLocationUpdated($activeOrder, $location, $eta))->toOthers();
        }

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'eta' => $eta,
        ]);
    }

    public function updateApi(Request $request)
    {
        // Same as update() but for API calls
        return $this->update($request);
    }

    /**
     * Calculate ETA based on distance and speed
     */
    private function calculateETA($fromLat, $fromLng, $toLat, $toLng, $speed)
    {
        // Calculate distance in km using Haversine formula
        $earthRadius = 6371;

        $latDiff = deg2rad($toLat - $fromLat);
        $lngDiff = deg2rad($toLng - $fromLng);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($fromLat)) * cos(deg2rad($toLat)) *
             sin($lngDiff / 2) * sin($lngDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        // Calculate ETA in minutes
        // If speed is less than 5 km/h (traffic jam), use default 20 km/h
        $effectiveSpeed = ($speed && $speed >= 5) ? $speed : 20;
        $eta = ($distance / $effectiveSpeed) * 60;

        return max(ceil($eta), 5); // Minimum 5 minutes
    }
}
