@extends('layouts.customer')

@section('title', 'Checkout - NASIASIA')

@section('content')
<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">📦 Checkout</h1>
    
    <form action="{{ route('customer.checkout.process') }}" method="POST">
        @csrf
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="md:col-span-2 space-y-6">
                <!-- Delivery Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Informasi Pengiriman</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penerima *</label>
                            <input type="text" name="delivery_name" value="{{ old('delivery_name', $user->name) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('delivery_name') border-red-500 @enderror">
                            @error('delivery_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                            <input type="tel" name="delivery_phone" value="{{ old('delivery_phone', $user->phone) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('delivery_phone') border-red-500 @enderror">
                            @error('delivery_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                            <textarea name="delivery_address" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('delivery_address') border-red-500 @enderror">{{ old('delivery_address', $user->address) }}</textarea>
                            @error('delivery_address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kota *</label>
                                <input type="text" name="delivery_city" value="{{ old('delivery_city', $user->city) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('delivery_city') border-red-500 @enderror">
                                @error('delivery_city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Pos</label>
                                <input type="text" name="delivery_postal_code" value="{{ old('delivery_postal_code') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Pengiriman</label>
                            <textarea name="delivery_notes" rows="2" placeholder="Patokan alamat, warna rumah, dll" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">{{ old('delivery_notes') }}</textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jadwal Pengiriman (Opsional)</label>
                            <input type="datetime-local" name="scheduled_delivery" value="{{ old('scheduled_delivery') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                            <p class="mt-1 text-xs text-gray-500">Kosongkan untuk pengiriman secepatnya</p>
                        </div>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Pesanan Anda</h2>
                    
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                        <div class="flex items-center space-x-4 pb-4 border-b">
                            <img src="{{ asset($item['product']->image ?? 'images/placeholder.jpg') }}" alt="{{ $item['product']->name }}" class="w-16 h-16 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            <div class="flex-1">
                                <h3 class="font-semibold">{{ $item['product']->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $item['quantity'] }} porsi × Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="font-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                    <h2 class="text-xl font-bold mb-4">Ringkasan Pembayaran</h2>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pajak (10%)</span>
                            <span class="font-semibold">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            @if($deliveryFee == 0)
                            <span class="font-semibold text-green-600">GRATIS</span>
                            @else
                            <span class="font-semibold">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                            @endif
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-bold">Total</span>
                                <span class="text-lg font-bold text-red-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    @if($deliveryFee == 0)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4">
                        <p class="text-sm text-green-700 font-semibold">🎉 Gratis Ongkir untuk area Bandung!</p>
                    </div>
                    @endif
                    
                    <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-lg font-bold hover:bg-red-700 transition">
                        Lanjut ke Pembayaran
                    </button>
                    
                    <a href="{{ route('customer.cart.index') }}" class="block w-full text-center text-red-600 py-3 hover:text-red-700 transition font-semibold">
                        Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
