@extends('layouts.customer')

@section('title', 'Dashboard - NASIASIA')

@section('content')
<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Selamat Datang, {{ $user->name }}! 👋</h1>
        <p class="text-gray-600 mt-2">Kelola pesanan dan tracking pengiriman Anda</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Pesanan</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalOrders }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Selesai</p>
                    <p class="text-3xl font-bold mt-2">{{ $completedOrders }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm">Total Belanja</p>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                </div>
                <div class="bg-red-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Active Delivery -->
    @if($activeDelivery)
    <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold flex items-center">
                <span class="animate-pulse mr-3">🚚</span>
                Pesanan Dalam Pengiriman
            </h2>
            <span class="bg-white text-orange-600 px-4 py-1 rounded-full text-sm font-bold">
                {{ \App\Helpers\OrderHelper::getStatusLabel($activeDelivery->status) }}
            </span>
        </div>
        
        <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-4">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <p class="text-orange-100 text-sm">No. Pesanan</p>
                    <p class="font-bold text-lg">{{ $activeDelivery->order_number }}</p>
                </div>
                <div>
                    <p class="text-orange-100 text-sm">Driver</p>
                    <p class="font-bold text-lg">{{ $activeDelivery->driver->name ?? 'Menunggu driver' }}</p>
                </div>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('customer.tracking.show', $activeDelivery->id) }}" class="flex-1 bg-white text-red-600 text-center py-3 rounded-lg font-bold hover:bg-red-50 transition">
                📍 Lacak Realtime
            </a>
            <a href="{{ route('customer.orders.show', $activeDelivery->id) }}" class="flex-1 bg-red-700 text-white text-center py-3 rounded-lg font-bold hover:bg-red-800 transition">
                Lihat Detail
            </a>
        </div>
    </div>
    @endif
    
    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('customer.orders.index') }}" class="text-red-600 hover:text-red-700 font-semibold">
                Lihat Semua →
            </a>
        </div>
        
        @if($recentOrders->count() > 0)
        <div class="space-y-4">
            @foreach($recentOrders as $order)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold {{ \App\Helpers\OrderHelper::getStatusBadgeColor($order->status) }}">
                        {{ \App\Helpers\OrderHelper::getStatusLabel($order->status) }}
                    </span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">{{ $order->items->count() }} item</p>
                        <p class="font-bold text-lg text-red-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @if($order->status === 'on_delivery')
                        <a href="{{ route('customer.tracking.show', $order->id) }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition text-sm font-semibold">
                            Lacak
                        </a>
                        @endif
                        <a href="{{ route('customer.orders.show', $order->id) }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition text-sm font-semibold">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-4 text-lg font-semibold text-gray-900">Belum ada pesanan</h3>
            <p class="mt-2 text-gray-600">Yuk mulai pesan menu favorit Anda!</p>
            <a href="{{ route('menu.index') }}" class="inline-block mt-4 bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                Lihat Menu
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
