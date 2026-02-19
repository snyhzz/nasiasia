<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Driver;

class DriverDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $driver = Driver::where('user_id', $user->id)->firstOrFail();

        // Get assigned orders
        $assignedOrders = Order::where('driver_id', $user->id)
            ->where('status', 'ready_for_pickup')
            ->with(['items', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get active delivery
        $activeDelivery = Order::where('driver_id', $user->id)
            ->where('status', 'on_delivery')
            ->with(['items', 'user'])
            ->first();

        // Statistics
        $totalDeliveries = Order::where('driver_id', $user->id)
            ->where('status', 'delivered')
            ->count();

        $todayDeliveries = Order::where('driver_id', $user->id)
            ->whereDate('actual_delivery', today())
            ->where('status', 'delivered')
            ->count();

        $monthlyEarnings = Order::where('driver_id', $user->id)
            ->whereMonth('actual_delivery', now()->month)
            ->where('status', 'delivered')
            ->sum('delivery_fee');

        return view('driver.dashboard', compact(
            'driver',
            'assignedOrders',
            'activeDelivery',
            'totalDeliveries',
            'todayDeliveries',
            'monthlyEarnings'
        ));
    }

    public function toggleStatus(Request $request)
    {
        $user = Auth::user();
        $driver = Driver::where('user_id', $user->id)->firstOrFail();

        // Check if driver has active delivery
        $hasActiveDelivery = Order::where('driver_id', $user->id)
            ->where('status', 'on_delivery')
            ->exists();

        if ($hasActiveDelivery && $driver->status === 'busy') {
            return redirect()->back()->with('error', 'Tidak dapat offline saat masih ada pengiriman aktif!');
        }

        // Toggle status: available <-> offline
        $newStatus = $driver->status === 'available' ? 'offline' : 'available';
        
        $driver->update(['status' => $newStatus]);

        $message = $newStatus === 'available' 
            ? 'Status Anda sekarang ONLINE. Siap menerima pesanan!' 
            : 'Status Anda sekarang OFFLINE.';

        return redirect()->back()->with('success', $message);
    }
}
