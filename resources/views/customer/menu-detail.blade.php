@extends('layouts.app')

@section('title', $product->name . ' - NASIASIA')

@section('content')
<div class="bg-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center space-x-2 text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-red-600">Beranda</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('menu.index') }}" class="hover:text-red-600">Menu</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('menu.category', $product->category->slug) }}" class="hover:text-red-600">{{ $product->category->name }}</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-medium">{{ $product->name }}</li>
            </ol>
        </nav>
        
        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Product Image -->
            <div>
                <div class="sticky top-4">
                    <img src="{{ asset($product->image ?? 'images/placeholder.jpg') }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-xl shadow-lg" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    
                    @if($product->hasDiscount())
                    <div class="absolute top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-full font-bold">
                        DISKON {{ $product->discount_percentage }}%
                    </div>
                    @endif
                    
                    @if($product->is_healthy)
                    <div class="mt-4 bg-green-50 border-2 border-green-600 rounded-lg p-4">
                        <div class="flex items-center text-green-700 font-bold mb-2">
                            <span class="text-2xl mr-2">🥗</span>
                            <span>HEALTHY FOOD</span>
                        </div>
                        <p class="text-sm text-green-600">Menu sehat dengan label nutrisi lengkap</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Product Info -->
            <div>
                <div class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold mb-3">
                    {{ $product->category->name }}
                </div>
                
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <div class="flex items-center mb-4">
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $product->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endfor
                        <span class="ml-2 text-gray-600">{{ $product->rating }} ({{ $product->review_count }} reviews)</span>
                    </div>
                    <span class="mx-3 text-gray-400">•</span>
                    <span class="text-gray-600">{{ $product->sold_count }} terjual</span>
                </div>
                
                <div class="mb-6">
                    @if($product->hasDiscount())
                    <div class="flex items-baseline">
                        <span class="text-gray-400 line-through text-xl mr-3">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-red-600 font-bold text-4xl">Rp {{ number_format($product->final_price, 0, ',', '.') }}</span>
                    </div>
                    @else
                    <span class="text-red-600 font-bold text-4xl">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-2">
                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Waktu persiapan: <strong>{{ $product->preparation_time }} menit</strong></span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span>Ukuran porsi: <strong>{{ $product->serving_size }}</strong></span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Minimum order: <strong>{{ $product->minimum_order }} porsi</strong></span>
                    </div>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed">{{ $product->description }}</p>
                
                @if($product->ingredients)
                <div class="mb-6">
                    <h3 class="font-bold text-lg mb-2">Komposisi:</h3>
                    <p class="text-gray-700">{{ $product->ingredients }}</p>
                </div>
                @endif
                
                <!-- Add to Cart Form -->
                @auth
                <form action="{{ route('customer.cart.add') }}" method="POST" class="mb-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="flex items-center space-x-4 mb-4">
                        <label class="font-semibold">Jumlah:</label>
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="button" onclick="decrementQty()" class="px-4 py-2 text-gray-600 hover:bg-gray-100">-</button>
                            <input type="number" id="quantity" name="quantity" value="{{ $product->minimum_order }}" min="{{ $product->minimum_order }}" class="w-20 text-center border-0 focus:ring-0">
                            <button type="button" onclick="incrementQty()" class="px-4 py-2 text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                        <span class="text-gray-600">porsi</span>
                    </div>
                    
                    <button type="submit" class="w-full bg-red-600 text-white py-4 rounded-lg font-bold text-lg hover:bg-red-700 transition transform hover:scale-105 shadow-lg">
                        🛒 Tambah ke Keranjang
                    </button>
                </form>
                @else
                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4 mb-6">
                    <p class="text-yellow-800">Silakan <a href="{{ route('login') }}" class="font-bold underline">login</a> untuk memesan produk ini.</p>
                </div>
                @endauth
            </div>
        </div>
        
        <!-- Nutrition Label -->
        @if($product->nutritionLabel)
        <div class="bg-gradient-to-br from-green-50 to-teal-50 rounded-xl p-8 mb-12 border-2 border-green-200">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="text-3xl mr-3">📊</span>
                Informasi Nutrisi
            </h2>
            
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg p-4 shadow">
                    <div class="text-3xl font-bold text-red-600">{{ $product->nutritionLabel->calories }}</div>
                    <div class="text-sm text-gray-600">Kalori (kcal)</div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <div class="text-3xl font-bold text-blue-600">{{ $product->nutritionLabel->protein }}g</div>
                    <div class="text-sm text-gray-600">Protein</div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <div class="text-3xl font-bold text-yellow-600">{{ $product->nutritionLabel->carbohydrates }}g</div>
                    <div class="text-sm text-gray-600">Karbohidrat</div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <div class="text-3xl font-bold text-green-600">{{ $product->nutritionLabel->fat }}g</div>
                    <div class="text-sm text-gray-600">Lemak</div>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mt-6">
                <div>
                    <h4 class="font-semibold mb-2">Vitamin:</h4>
                    <p class="text-gray-700">{{ $product->nutritionLabel->vitamins }}</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-2">Mineral:</h4>
                    <p class="text-gray-700">{{ $product->nutritionLabel->minerals }}</p>
                </div>
            </div>
            
            @if($product->nutritionLabel->dietary_info)
            <div class="mt-4">
                <h4 class="font-semibold mb-2">Dietary Info:</h4>
                <p class="text-gray-700">{{ $product->nutritionLabel->dietary_info }}</p>
            </div>
            @endif
        </div>
        @endif
        
        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Menu Terkait</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="relative">
                        <img src="{{ asset($related->image ?? 'images/placeholder.jpg') }}" alt="{{ $related->name }}" class="w-full h-48 object-cover" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $related->name }}</h3>
                        <p class="text-red-600 font-bold text-lg mb-3">Rp {{ number_format($related->final_price, 0, ',', '.') }}</p>
                        <a href="{{ route('menu.show', $related->slug) }}" class="block w-full bg-red-600 text-white text-center py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const minOrder = {{ $product->minimum_order }};

function incrementQty() {
    const input = document.getElementById('quantity');
    input.value = parseInt(input.value) + 1;
}

function decrementQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > minOrder) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
@endpush
