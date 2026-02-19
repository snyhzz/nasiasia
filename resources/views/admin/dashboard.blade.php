@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm">Total Pesanan</p>
                <p class="text-3xl font-bold mt-2">{{ $totalOrders }}</p>
                <p class="text-blue-100 text-xs mt-1">Hari ini: {{ $todayOrders }}</p>
            </div>
            <div class="bg-blue-400 bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm">Total Pendapatan</p>
                <p class="text-3xl font-bold mt-2">{{ number_format($totalRevenue / 1000000, 1) }}Jt</p>
                <p class="text-green-100 text-xs mt-1">Hari ini: {{ number_format($todayRevenue / 1000, 0) }}rb</p>
            </div>
            <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm">Pesanan Pending</p>
                <p class="text-3xl font-bold mt-2">{{ $pendingOrders }}</p>
                <p class="text-yellow-100 text-xs mt-1">Perlu ditindaklanjuti</p>
            </div>
            <div class="bg-yellow-400 bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm">Driver Tersedia</p>
                <p class="text-3xl font-bold mt-2">{{ $availableDrivers }}</p>
                <p class="text-purple-100 text-xs mt-1">Siap antar</p>
            </div>
            <div class="bg-purple-400 bg-opacity-30 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-8 mb-8">
    <!-- Recent Orders -->
    <div class="md:col-span-2 bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-red-600 hover:text-red-700 font-semibold text-sm">
                Lihat Semua →
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 text-sm font-semibold text-gray-700">No. Pesanan</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-700">Customer</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-700">Total</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-700">Status</th>
                        <th class="text-left py-3 text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 text-sm">{{ $order->order_number }}</td>
                        <td class="py-3 text-sm">{{ $order->user->name }}</td>
                        <td class="py-3 text-sm font-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="py-3 text-sm">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ \App\Helpers\OrderHelper::getStatusBadgeColor($order->status) }}">
                                {{ \App\Helpers\OrderHelper::getStatusLabel($order->status) }}
                            </span>
                        </td>
                        <td class="py-3 text-sm">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-700">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Top Products -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold mb-6">Produk Terlaris</h2>
        
        <div class="space-y-4">
            @foreach($topProducts as $product)
            <div class="flex items-center space-x-3">
                <img src="{{ asset($product->image ?? 'images/placeholder.jpg') }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                <div class="flex-1">
                    <p class="font-semibold text-sm">{{ $product->name }}</p>
                    <p class="text-xs text-gray-600">{{ $product->sold_count }} terjual</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-red-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
