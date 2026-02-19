@extends('layouts.app')

@section('title', 'NASIASIA - Platform Catering Digital')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-red-600 via-red-700 to-orange-600 text-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-6xl font-bold mb-6">
            Catering Digital untuk Event & Komunitas
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-red-100">
            Pesan makanan sehat dengan tracking realtime. Gratis ongkir area Bandung!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('menu.index') }}" class="bg-white text-red-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-red-50 transition">
                Lihat Menu
            </a>
            <a href="#features" class="border-2 border-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-red-600 transition">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Menu Favorit</h2>
            <p class="text-lg text-gray-600">Pilihan terbaik dari NASIASIA</p>
        </div>
        
        @if(count($featuredProducts) > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition">
                <img src="{{ asset($product->image ?? 'images/placeholder.jpg') }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-t-xl">
                <div class="p-4">
                    <h3 class="font-bold text-lg mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-3">{{ Str::limit($product->description, 60) }}</p>
                    <div class="flex items-center justify-between">
                        <p class="text-red-600 font-bold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('menu.show', $product->slug) }}" class="text-red-600 hover:text-red-700 font-semibold">Lihat Detail →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500">Belum ada produk featured. <a href="{{ route('admin.products.index') }}" class="text-red-600">Tambah sekarang</a></p>
        </div>
        @endif
    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-red-600 text-white text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap Memesan?</h2>
        <p class="text-xl mb-8">Pesan sekarang dan nikmati tracking realtime!</p>
        <a href="{{ route('menu.index') }}" class="inline-block bg-white text-red-600 px-12 py-4 rounded-lg font-bold text-lg hover:bg-red-50 transition">
            Mulai Pesan
        </a>
    </div>
</section>
@endsection
