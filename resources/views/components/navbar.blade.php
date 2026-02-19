<nav class="bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold hover:text-red-200 transition">
                    NASIASIA
                </a>
            </div>
            
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-red-200 transition">Beranda</a>
                <a href="{{ route('menu.index') }}" class="hover:text-red-200 transition">Menu</a>
                <a href="{{ route('about') }}" class="hover:text-red-200 transition">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="hover:text-red-200 transition">Kontak</a>
                
                @auth
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('customer.cart.index') }}" class="relative hover:text-red-200 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span class="absolute -top-2 -right-2 bg-yellow-400 text-red-700 text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center" id="cart-count">0</span>
                        </a>
                        <a href="{{ route('customer.dashboard') }}" class="bg-white text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-50 transition">
                            Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:text-red-200 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-white text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-50 transition">
                        Daftar
                    </a>
                @endauth
            </div>
            
            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button type="button" class="text-white hover:text-red-200" id="mobile-menu-button">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu -->
    <div class="md:hidden hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Beranda</a>
            <a href="{{ route('menu.index') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Menu</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Tentang Kami</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Kontak</a>
            @auth
                @if(Auth::user()->role === 'customer')
                    <a href="{{ route('customer.cart.index') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Keranjang</a>
                    <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Masuk</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 hover:bg-red-500 rounded">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

@push('scripts')
<script>
    document.getElementById('mobile-menu-button').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
    
    // Update cart count
    function updateCartCount() {
        fetch('{{ route("customer.cart.index") }}')
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const cartItems = doc.querySelectorAll('.cart-item');
                document.getElementById('cart-count').textContent = cartItems.length;
            });
    }
    
    @auth
    updateCartCount();
    @endauth
</script>
@endpush
