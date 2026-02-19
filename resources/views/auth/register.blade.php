@extends('layouts.guest')

@section('title', 'Daftar - NASIASIA')

@section('content')
<div class="p-8">
    <div class="max-w-md mx-auto space-y-6">
        <!-- Logo -->
        <div class="text-center">
            <div class="mx-auto h-20 w-20 bg-gradient-to-r from-red-500 to-orange-500 rounded-2xl flex items-center justify-center">
                <span class="text-3xl font-bold text-white">N</span>
            </div>
            <h2 class="mt-6 text-3xl font-bold text-gray-900">Buat Akun NASIASIA</h2>
            <p class="mt-2 text-sm text-gray-600">Daftar untuk mulai memesan</p>
        </div>

        <!-- Register Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf
            
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Lengkap *
                </label>
                <input id="name" 
                       type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       autocomplete="name"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200 bg-white shadow-sm @error('name') border-red-500 ring-1 ring-red-500 @enderror">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email *
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200 bg-white shadow-sm @error('email') border-red-500 ring-1 ring-red-500 @enderror">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Nomor Telepon *
                </label>
                <input id="phone" 
                       type="tel" 
                       name="phone" 
                       value="{{ old('phone') }}" 
                       required 
                       placeholder="081234567890"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200 bg-white shadow-sm @error('phone') border-red-500 ring-1 ring-red-500 @enderror">
                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password *
                </label>
                <div class="relative">
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200 bg-white shadow-sm @error('password') border-red-500 ring-1 ring-red-500 @enderror">
                    <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <svg id="eye-icon" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                    Konfirmasi Password *
                </label>
                <div class="relative">
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-200 bg-white shadow-sm">
                </div>
            </div>

            <!-- Role Selection -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Akun *</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center p-3 border border-gray-300 rounded-xl cursor-pointer hover:border-red-300 transition @error('role') border-red-500 @enderror">
                        <input type="radio" name="role" value="customer" {{ old('role') == 'customer' ? 'checked' : '' }} required class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 focus:ring-red-500">
                        <span class="ml-3">
                            <span class="block text-sm font-semibold text-gray-900">Customer</span>
                            <span class="block text-xs text-gray-500">Pesan makanan untuk diri sendiri</span>
                        </span>
                    </label>
                    
                    <label class="flex items-center p-3 border border-gray-300 rounded-xl cursor-pointer hover:border-red-300 transition @error('role') border-red-500 @enderror">
                        <input type="radio" name="role" value="driver" {{ old('role') == 'driver' ? 'checked' : '' }} required class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 focus:ring-red-500">
                        <span class="ml-3">
                            <span class="block text-sm font-semibold text-gray-900">Driver</span>
                            <span class="block text-xs text-gray-500">Jadi driver pengantar</span>
                        </span>
                    </label>
                </div>
                @error('role')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Register Button -->
            <button type="submit" 
                    class="w-full bg-gradient-to-r from-red-600 to-orange-500 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-xl hover:from-red-700 hover:to-orange-600 focus:ring-4 focus:ring-red-300 transform hover:scale-[1.02] transition-all duration-200">
                Daftar Akun
            </button>
        </form>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-red-600 hover:text-red-700">
                    Masuk sekarang
                </a>
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const eyeIcon = document.querySelector(`#${fieldId}~button svg`);
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
    } else {
        passwordField.type = 'password';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
    }
}

// Password match validation
const passwordField = document.getElementById('password');
const confirmField = document.getElementById('password_confirmation');

[passwordField, confirmField].forEach(field => {
    field?.addEventListener('input', function() {
        if (confirmField.value && passwordField.value !== confirmField.value) {
            confirmField.classList.add('border-red-500', 'ring-1', 'ring-red-500');
        } else {
            confirmField.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
        }
    });
});
</script>
@endpush
