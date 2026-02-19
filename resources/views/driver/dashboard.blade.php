@extends('layouts.driver')

@section('title', 'Driver Dashboard - NASIASIA')

@section('content')
<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard Driver</h1>
        <p class="text-gray-600 mt-2">Halo, {{ Auth::user()->name }}! 👋</p>
    </div>
    
    <!-- Status Toggle -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Status Ketersediaan</h3>
                <p class="text-gray-600">
                    @if($driver->status === 'available')
                    Anda sedang <span class="text-green-600 font-bold">ONLINE</span> dan siap menerima pesanan
                    @elseif($driver->status === 'busy')
                    Anda sedang <span class="text-orange-600 font-bold">SIBUK</span> dengan pengiriman
                    @else
                    Anda sedang <span class="text-gray-600 font-bold">OFFLINE</span>
                    @endif
                </p>
            </div>
            
            <form action="{{ route('driver.status.toggle') }}" method="POST">
                @csrf
                <button type="submit" class="px-8 py-4 rounded-lg font-bold text-lg transition transform hover:scale-105 {{ $driver->status === 'available' ? 'bg-red-600 text-white hover:bg-red-700' : 'bg-green-600 text-white hover:bg-green-700' }}">
                    @if($driver->status === 'available')
                    📴 Offline
                    @else
                    ✅ Online
                    @endif
                </button>
            </form>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Pengiriman</p>
                    <p class="text-3xl font-bold mt-2">{{ $totalDeliveries }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Hari Ini</p>
                    <p class="text-3xl font-bold mt-2">{{ $todayDeliveries }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Pendapatan Bulan Ini</p>
                    <p class="text-3xl font-bold mt-2">{{ number_format($monthlyEarnings / 1000, 0) }}rb</p>
                </div>
                <div class="bg-yellow-400 bg-opacity-30 rounded-full p-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Active Delivery -->
    @if($activeDelivery)
    <div class="bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold flex items-center">
                <span class="animate-pulse mr-3">🚚</span>
                Pengiriman Aktif
            </h2>
            <span class="bg-white text-orange-600 px-4 py-2 rounded-full text-sm font-bold">
                ON DELIVERY
            </span>
        </div>
        
        <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-4">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <p class="text-orange-100 text-sm">No. Pesanan</p>
                    <p class="font-bold text-lg">{{ $activeDelivery->order_number }}</p>
                </div>
                <div>
                    <p class="text-orange-100 text-sm">Customer</p>
                    <p class="font-bold text-lg">{{ $activeDelivery->delivery_name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-orange-100 text-sm">Alamat Tujuan</p>
                    <p class="font-bold">{{ $activeDelivery->delivery_address }}</p>
                </div>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('driver.deliveries.show', $activeDelivery->id) }}" class="flex-1 bg-white text-red-600 text-center py-3 rounded-lg font-bold hover:bg-red-50 transition">
                📍 Lihat Detail & Update Lokasi
            </a>
            <form action="{{ route('driver.deliveries.complete', $activeDelivery->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Konfirmasi pesanan sudah sampai?')">
                @csrf
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition">
                    ✅ Selesaikan Pengiriman
                </button>
            </form>
        </div>
    </div>
    @endif
    
    <!-- Assigned Orders -->
    @if($assignedOrders->count() > 0)
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Pesanan Siap Diambil</h2>
        
        <div class="space-y-4">
            @foreach($assignedOrders as $order)
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-600">{{ $order->user->name }} - {{ $order->delivery_phone }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                        SIAP DIAMBIL
                    </span>
                </div>
                
                <div class="mb-3">
                    <p class="text-sm text-gray-600">Alamat:</p>
                    <p class="text-sm font-semibold">{{ $order->delivery_address }}, {{ $order->delivery_city }}</p>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">{{ $order->items->count() }} item</p>
                        <p class="font-bold text-lg text-red-600">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    </div>
                    <form action="{{ route('driver.deliveries.start', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                            🚀 Mulai Pengiriman
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    @if(!$activeDelivery)
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Pesanan</h3>
        <p class="text-gray-600">Pastikan status Anda ONLINE untuk menerima pesanan</p>
    </div>
    @endif
    @endif
</div>
@endsection
