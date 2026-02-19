<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total');
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        // Today's statistics
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'delivered')
            ->sum('total');

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')
            ->orWhere('status', 'confirmed')
            ->count();

        // Active deliveries
        $activeDeliveries = Order::whereIn('status', ['on_delivery', 'ready_for_pickup'])
            ->count();

        // Recent orders
        $recentOrders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Top selling products
        $topProducts = Product::orderBy('sold_count', 'desc')
            ->take(5)
            ->get();

        // Available drivers
        $availableDrivers = Driver::where('status', 'available')
            ->where('is_active', true)
            ->count();

        // Monthly revenue chart data (last 6 months)
        $monthlyRevenue = Order::where('status', 'delivered')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'totalCustomers',
            'totalProducts',
            'todayOrders',
            'todayRevenue',
            'pendingOrders',
            'activeDeliveries',
            'recentOrders',
            'topProducts',
            'availableDrivers',
            'monthlyRevenue'
        ));
    }
}
