@extends('layouts.customer')

@section('title', 'Pembayaran - NASIASIA')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">💳 Pembayaran</h1>
    
    <div class="grid md:grid-cols-3 gap-8">
        <!-- Payment Info -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Informasi Pesanan</h2>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">No. Pesanan</span>
                        <span class="font-bold">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal</span>
                        <span class="font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status Pembayaran</span>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ \App\Helpers\OrderHelper::getPaymentStatusColor($payment->status) }}">
                            {{ strtoupper($payment->status) }}
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Payment Method -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold mb-4">Metode Pembayaran</h2>
                
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-lg p-6 mb-6">
                    <div class="flex items-center mb-4">
                        <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <div>
                            <h3 class="font-bold text-lg">Midtrans Payment Gateway</h3>
                            <p class="text-sm text-gray-600">Pembayaran aman dan terpercaya</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-4 gap-3 mb-4">
                        <div class="bg-white rounded p-2 text-center">
                            <img src="https://via.placeholder.com/60x30/1E40AF/FFFFFF?text=BCA" alt="BCA" class="mx-auto">
                        </div>
                        <div class="bg-white rounded p-2 text-center">
                            <img src="https://via.placeholder.com/60x30/EF4444/FFFFFF?text=BNI" alt="BNI" class="mx-auto">
                        </div>
                        <div class="bg-white rounded p-2 text-center">
                            <img src="https://via.placeholder.com/60x30/3B82F6/FFFFFF?text=BRI" alt="BRI" class="mx-auto">
                        </div>
                        <div class="bg-white rounded p-2 text-center">
                            <img src="https://via.placeholder.com/60x30/10B981/FFFFFF?text=Gopay" alt="Gopay" class="mx-auto">
                        </div>
                    </div>
                    
                    <p class="text-sm text-gray-600">
                        Tersedia: Transfer Bank, Credit Card, E-Wallet (Gopay, ShopeePay), dan QRIS
                    </p>
                </div>
                
                @if($payment->status === 'pending')
                <button id="pay-button" class="w-full bg-blue-600 text-white py-4 rounded-lg font-bold hover:bg-blue-700 transition text-lg">
                    Bayar Sekarang
                </button>
                
                <p class="text-center text-sm text-gray-600 mt-4">
                    Batas waktu pembayaran: <strong>{{ $payment->expired_at->format('d M Y, H:i') }}</strong>
                </p>
                @elseif($payment->status === 'success')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                    <svg class="mx-auto h-12 w-12 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-green-700 font-bold">Pembayaran Berhasil!</p>
                    <p class="text-sm text-green-600 mt-2">Pesanan Anda sedang diproses</p>
                </div>
                
                <a href="{{ route('customer.orders.show', $order->id) }}" class="block w-full bg-red-600 text-white text-center py-4 rounded-lg font-bold hover:bg-red-700 transition text-lg mt-4">
                    Lihat Status Pesanan
                </a>
                @elseif($payment->status === 'failed')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                    <svg class="mx-auto h-12 w-12 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <p class="text-red-700 font-bold">Pembayaran Gagal</p>
                    <p class="text-sm text-red-600 mt-2">{{ $payment->failure_reason ?? 'Terjadi kesalahan' }}</p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Ringkasan</h2>
                
                <div class="space-y-3 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Pajak</span>
                        <span class="font-semibold">Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Ongkir</span>
                        @if($order->delivery_fee == 0)
                        <span class="font-semibold text-green-600">GRATIS</span>
                        @else
                        <span class="font-semibold">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <div class="border-t pt-3">
                        <div class="flex justify-between">
                            <span class="font-bold text-lg">Total</span>
                            <span class="font-bold text-xl text-red-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="border-t pt-4">
                    <h3 class="font-semibold mb-2 text-sm">Alamat Pengiriman:</h3>
                    <p class="text-sm text-gray-700">{{ $order->delivery_name }}</p>
                    <p class="text-sm text-gray-700">{{ $order->delivery_phone }}</p>
                    <p class="text-sm text-gray-600 mt-2">{{ $order->delivery_address }}, {{ $order->delivery_city }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button')?.addEventListener('click', function () {
    snap.pay('{{ $payment->payment_url }}', {
        onSuccess: function(result) {
            console.log('success', result);
            window.location.href = '{{ route("customer.orders.show", $order->id) }}';
        },
        onPending: function(result) {
            console.log('pending', result);
            alert('Menunggu pembayaran Anda');
        },
        onError: function(result) {
            console.log('error', result);
            alert('Pembayaran gagal');
        },
        onClose: function() {
            console.log('customer closed the popup without finishing the payment');
        }
    });
});
</script>
@endpush
