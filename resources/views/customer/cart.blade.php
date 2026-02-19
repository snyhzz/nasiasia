@extends('layouts.customer')

@section('title', 'Keranjang Belanja - NASIASIA')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">🛒 Keranjang Belanja</h1>
    
    @if(count($cartItems) > 0)
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="md:col-span-2 space-y-4">
            @foreach($cartItems as $item)
            <div class="bg-white rounded-lg shadow-lg p-6 cart-item">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset($item['product']->image ?? 'images/placeholder.jpg') }}" alt="{{ $item['product']->name }}" class="w-24 h-24 object-cover rounded-lg" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    
                    <div class="flex-1">
                        <h3 class="font-bold text-lg text-gray-900">{{ $item['product']->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $item['product']->category->name }}</p>
                        <p class="text-red-600 font-bold text-lg mt-2">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>
                    
                    <div class="text-right">
                        <form action="{{ route('customer.cart.update', $item['product']->id) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center space-x-2">
                                <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit();" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="{{ $item['product']->minimum_order }}" class="w-16 text-center border border-gray-300 rounded">
                                <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit();" class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                            </div>
                        </form>
                        
                        <form action="{{ route('customer.cart.remove', $item['product']->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                        </form>
                        
                        <p class="text-gray-900 font-bold mt-2">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Order Summary -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Ringkasan Pesanan</h2>
                
                <div class="space-y-3 mb-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pajak (10%)</span>
                        <span class="font-semibold">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-lg font-bold text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('customer.checkout.index') }}" class="block w-full bg-red-600 text-white text-center py-3 rounded-lg font-bold hover:bg-red-700 transition">
                    Lanjut ke Checkout
                </a>
                
                <a href="{{ route('menu.index') }}" class="block w-full text-center text-red-600 py-3 hover:text-red-700 transition font-semibold">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Kosong</h3>
        <p class="text-gray-600 mb-6">Anda belum menambahkan produk ke keranjang</p>
        <a href="{{ route('menu.index') }}" class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
            Mulai Belanja
        </a>
    </div>
    @endif
</div>
@endsection
