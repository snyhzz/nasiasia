<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with(['items.product', 'payment'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get active delivery
        $activeDelivery = Order::where('user_id', $user->id)
            ->whereIn('status', ['on_delivery', 'ready_for_pickup'])
            ->with(['driver.driverProfile', 'items'])
            ->first();

        // Statistics
        $totalOrders = Order::where('user_id', $user->id)->count();
        $completedOrders = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->count();
        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->sum('total');

        return view('customer.dashboard', compact(
            'user',
            'recentOrders',
            'activeDelivery',
            'totalOrders',
            'completedOrders',
            'totalSpent'
        ));
    }
}
