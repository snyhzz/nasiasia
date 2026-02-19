<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\DriverLocation;

class TrackingController extends Controller
{
    public function show(Order $order)
    {
        // Check authorization
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items', 'driver.driverProfile', 'tracking']);

        // Get latest driver location if order is on delivery
        $driverLocation = null;
        if ($order->driver_id && $order->status === 'on_delivery') {
            $driverLocation = DriverLocation::where('driver_id', $order->driver->driverProfile->id)
                ->where('order_id', $order->id)
                ->orderBy('recorded_at', 'desc')
                ->first();
        }

        return view('customer.tracking', compact('order', 'driverLocation'));
    }

    public function getTrackingData($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['tracking', 'driver.driverProfile'])
            ->firstOrFail();

        $data = [
            'order_number' => $order->order_number,
            'status' => $order->status,
            'tracking' => $order->tracking->map(function ($track) {
                return [
                    'status' => $track->status,
                    'description' => $track->description,
                    'notes' => $track->notes,
                    'timestamp' => $track->created_at->format('Y-m-d H:i:s'),
                ];
            }),
        ];

        // Add driver location if on delivery
        if ($order->driver_id && $order->status === 'on_delivery') {
            $location = DriverLocation::where('driver_id', $order->driver->driverProfile->id)
                ->where('order_id', $order->id)
                ->orderBy('recorded_at', 'desc')
                ->first();

            if ($location) {
                $data['driver_location'] = [
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'speed' => $location->speed,
                    'updated_at' => $location->recorded_at->format('Y-m-d H:i:s'),
                ];
            }
        }

        return response()->json($data);
    }

    public function getDriverLocation(Order $order)
    {
        if (!$order->driver_id || $order->status !== 'on_delivery') {
            return response()->json(['error' => 'No active delivery'], 404);
        }

        $location = DriverLocation::where('driver_id', $order->driver->driverProfile->id)
            ->where('order_id', $order->id)
            ->orderBy('recorded_at', 'desc')
            ->first();

        if (!$location) {
            return response()->json(['error' => 'Location not found'], 404);
        }

        return response()->json([
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'speed' => $location->speed,
            'heading' => $location->heading,
            'accuracy' => $location->accuracy,
            'updated_at' => $location->recorded_at->toIso8601String(),
        ]);
    }
}
