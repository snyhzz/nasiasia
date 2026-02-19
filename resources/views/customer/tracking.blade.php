@extends('layouts.customer')

@section('title', 'Lacak Pesanan - NASIASIA')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('customer.orders.show', $order->id) }}" class="text-red-600 hover:text-red-700 font-semibold flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Detail Pesanan
        </a>
    </div>
    
    <h1 class="text-3xl font-bold text-gray-900 mb-8">📍 Lacak Pesanan Realtime</h1>
    
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Map -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
                <div id="map" style="height: 500px; width: 100%;"></div>
            </div>
            
            <!-- Driver Info -->
            @if($order->driver)
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Informasi Driver
                </h3>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-blue-100 text-sm">Nama Driver</p>
                        <p class="font-bold text-lg">{{ $order->driver->name }}</p>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">Kendaraan</p>
                        <p class="font-bold text-lg">{{ $order->driver->driverProfile->vehicle_brand ?? 'Motor' }}</p>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">Nomor Kendaraan</p>
                        <p class="font-bold text-lg">{{ $order->driver->driverProfile->vehicle_number ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-blue-100 text-sm">Rating</p>
                        <p class="font-bold text-lg">⭐ {{ $order->driver->driverProfile->rating ?? '5.0' }}</p>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                <p class="text-yellow-800">Driver belum ditugaskan. Pesanan sedang disiapkan.</p>
            </div>
            @endif
        </div>
        
        <!-- Tracking Timeline -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Status Pesanan</h2>
                
                <div class="mb-6">
                    <p class="text-sm text-gray-600">No. Pesanan</p>
                    <p class="font-bold text-lg">{{ $order->order_number }}</p>
                </div>
                
                @if($order->estimated_delivery)
                <div class="bg-gradient-to-r from-orange-100 to-red-100 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700">Estimasi Tiba</p>
                    <p class="font-bold text-2xl text-red-600" id="eta-display">
                        {{ $order->estimated_delivery->format('H:i') }}
                    </p>
                    <p class="text-xs text-gray-600 mt-1" id="eta-minutes">
                        ~{{ now()->diffInMinutes($order->estimated_delivery) }} menit lagi
                    </p>
                </div>
                @endif
                
                <!-- Timeline -->
                <div class="space-y-4" id="tracking-timeline">
                    @foreach($order->tracking as $track)
                    <div class="flex">
                        <div class="flex flex-col items-center mr-4">
                            <div class="flex items-center justify-center w-8 h-8 {{ $loop->first ? 'bg-green-500' : 'bg-gray-300' }} rounded-full">
                                @if($loop->first)
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                @else
                                <div class="w-3 h-3 bg-white rounded-full"></div>
                                @endif
                            </div>
                            @if(!$loop->last)
                            <div class="w-0.5 h-full bg-gray-300 mt-1"></div>
                            @endif
                        </div>
                        <div class="pb-8">
                            <p class="font-bold text-gray-900">{{ $track->description }}</p>
                            <p class="text-sm text-gray-600">{{ $track->created_at->format('H:i, d M Y') }}</p>
                            @if($track->notes)
                            <p class="text-xs text-gray-500 mt-1">{{ $track->notes }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Initialize map
const map = L.map('map').setView([{{ $order->delivery_latitude ?? -6.9175 }}, {{ $order->delivery_longitude ?? 107.6191 }}], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Destination marker (customer address)
const destinationIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

const destinationMarker = L.marker([{{ $order->delivery_latitude ?? -6.9175 }}, {{ $order->delivery_longitude ?? 107.6191 }}], {icon: destinationIcon})
    .addTo(map)
    .bindPopup('<b>Tujuan Pengiriman</b><br>{{ $order->delivery_address }}');

// Driver marker
let driverMarker = null;
@if($driverLocation)
const driverIcon = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

driverMarker = L.marker([{{ $driverLocation->latitude }}, {{ $driverLocation->longitude }}], {icon: driverIcon})
    .addTo(map)
    .bindPopup('<b>Driver: {{ $order->driver->name }}</b>');

// Fit bounds to show both markers
const group = L.featureGroup([destinationMarker, driverMarker]);
map.fitBounds(group.getBounds().pad(0.1));
@endif

// Listen for real-time updates
@if($order->driver_id && $order->status === 'on_delivery')
Echo.private('order.{{ $order->id }}')
    .listen('.driver.location.updated', (e) => {
        console.log('Driver location updated:', e);
        
        const newLatLng = [e.driver_location.latitude, e.driver_location.longitude];
        
        if (driverMarker) {
            // Smooth animation to new position
            driverMarker.setLatLng(newLatLng);
        } else {
            // Create driver marker if doesn't exist
            const driverIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });
            
            driverMarker = L.marker(newLatLng, {icon: driverIcon})
                .addTo(map)
                .bindPopup('<b>Driver: {{ $order->driver->name }}</b>');
        }
        
        // Update ETA
        if (e.eta) {
            document.getElementById('eta-minutes').textContent = `~${e.eta} menit lagi`;
        }
        
        // Pan to driver location
        map.panTo(newLatLng);
    })
    .listen('.order.status.updated', (e) => {
        console.log('Order status updated:', e);
        
        // Reload page to show updated status
        location.reload();
    });
@endif

// Fallback: Polling for updates every 10 seconds
setInterval(async () => {
    try {
        const response = await fetch('/api/driver-location/{{ $order->id }}');
        if (response.ok) {
            const data = await response.json();
            const newLatLng = [data.latitude, data.longitude];
            
            if (driverMarker) {
                driverMarker.setLatLng(newLatLng);
            }
        }
    } catch (error) {
        console.error('Error fetching driver location:', error);
    }
}, 10000);
</script>
@endpush
