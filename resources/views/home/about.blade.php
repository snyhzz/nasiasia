@extends('layouts.app')

@section('title', 'Tentang Kami - NASIASIA')

@section('content')
<div class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Tentang NASIASIA</h1>
            <p class="text-xl text-gray-600">Platform catering digital modern untuk event dan komunitas</p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Kami Membuat Catering Lebih Mudah</h2>
                <p class="text-lg text-gray-600 mb-6">
                    NASIASIA adalah platform catering digital yang menggabungkan 
                    kemudahan aplikasi Gojek dengan kualitas catering profesional. 
                    Dengan tracking realtime, WhatsApp notification, dan menu sehat.
                </p>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <h3 class="font-bold text-lg">Tracking Realtime</h3>
                            <p class="text-gray-600">Lacak pengiriman seperti Gojek</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <h3 class="font-bold text-lg">Menu Sehat</h3>
                            <p class="text-gray-600">Label nutrisi lengkap</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <h3 class="font-bold text-lg">Gratis Ongkir</h3>
                            <p class="text-gray-600">Area Bandung</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('images/about-hero.jpg') }}" alt="About NASIASIA" class="rounded-2xl shadow-2xl w-full h-auto" onerror="this.src='https://via.placeholder.com/600x400/ef4444/ffffff?text=About+NASIASIA'">
            </div>
        </div>
    </div>
</div>
@endsection
