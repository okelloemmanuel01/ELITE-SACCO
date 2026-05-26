@extends('layouts.app')

@section('content')
<style>
    body { background: #1f2937 !important; }
    .content-wrapper { max-width: none !important; padding: 0 !important; }
</style>
<div class="fixed inset-0 flex items-center justify-center py-8 px-4 sm:px-6 lg:px-8 overflow-y-auto" style="background-color: #1f2937;">
    <div class="w-full max-w-md my-8">
        <!-- Logo and Branding -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-gray-500 to-gray-600 rounded-full flex items-center justify-center shadow-2xl">
                    <i class="fas fa-user-plus text-white text-3xl sm:text-4xl"></i>
                </div>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2">Create Your Account</h1>
            <p class="text-gray-300 text-sm sm:text-base">Join Elite SACCO today</p>
        </div>

        <!-- Register Card -->
        <div class="bg-gray-700/50 backdrop-blur-sm rounded-2xl shadow-2xl p-6 sm:p-8 space-y-6">
            <!-- Heading -->
            <div class="mb-6">
                <p class="text-gray-300 text-sm">Fill in the form below to get started</p>
            </div>

            <!-- Form -->
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Full Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-200 mb-2">Full Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input 
                            id="name" 
                            name="name" 
                            type="text" 
                            required
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="John Doe"
                            value="{{ old('name') }}">
                    </div>
                    @error('name')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-200 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="john@example.com"
                            value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Phone Number Field -->
                <div>
                    <label for="phone" class="block text-sm font-semibold text-gray-200 mb-2">Phone Number</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-phone text-gray-400"></i>
                        </div>
                        <input 
                            id="phone" 
                            name="phone" 
                            type="tel" 
                            required
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="0700000000"
                            value="{{ old('phone') }}">
                    </div>
                    @error('phone')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Referral Code Field (Required) -->
                @if ($referralCode)
                    <div>
                        <label for="referral_code" class="block text-sm font-semibold text-gray-200 mb-2">Referral Code <span class="text-gray-400">(from {{ $referrerName }})</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-gift text-gray-400"></i>
                            </div>
                            <input 
                                id="referral_code" 
                                name="referral_code" 
                                type="text" 
                                readonly
                                required
                                class="w-full pl-12 pr-4 py-3 bg-gray-500/50 rounded-lg text-gray-300 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                                value="{{ $referralCode }}">
                        </div>
                        <p class="text-gray-400 text-xs mt-1">
                            <i class="fas fa-check-circle"></i> You'll earn 5000 UGX bonus when membership is approved!
                        </p>
                    </div>
                @else
                    <div>
                        <label for="referral_code" class="block text-sm font-semibold text-gray-200 mb-2">Referral Code <span class="text-red-300">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-gift text-gray-400"></i>
                            </div>
                            <input 
                                id="referral_code" 
                                name="referral_code" 
                                type="text" 
                                required
                                class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                                placeholder="Enter referral code"
                                value="{{ old('referral_code') }}">
                        </div>
                        <p class="text-gray-300 text-xs mt-1">
                            <i class="fas fa-info-circle"></i> Enter a referral code to join. You'll earn 5000 UGX bonus when membership is approved!
                        </p>
                        @error('referral_code')
                            <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                @endif

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-200 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            required
                            class="w-full pl-12 pr-12 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="••••••••">
                        <button
                            type="button"
                            onclick="togglePassword('password', 'togglePasswordIcon')"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-200 transition">
                            <i id="togglePasswordIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-200 mb-2">Confirm Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            type="password" 
                            required
                            class="w-full pl-12 pr-12 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="••••••••">
                        <button
                            type="button"
                            onclick="togglePassword('password_confirmation', 'toggleConfirmIcon')"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-200 transition">
                            <i id="toggleConfirmIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Create Account Button -->
                <button 
                    type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-gray-600 to-gray-700 text-white font-bold rounded-lg hover:from-gray-700 hover:to-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 transition transform hover:scale-105 active:scale-95 shadow-lg">
                    <i class="fas fa-user-check mr-2"></i>Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-gray-700/50 text-gray-400">Already have an account?</span>
                </div>
            </div>

            <!-- Sign In Link -->
            <a 
                href="{{ route('login') }}"
                class="w-full py-3 px-4 bg-gray-600/30 text-gray-200 font-bold rounded-lg hover:bg-gray-500/50 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 transition text-center block">
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In
            </a>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-gray-400 text-sm">
            <p>By creating an account, you agree to our Terms of Service</p>
            <p class="mt-2">Questions? <a href="#" class="text-gray-300 hover:text-white">Contact Support</a></p>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, iconId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
@endsection
