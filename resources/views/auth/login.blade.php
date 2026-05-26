@extends('layouts.app')

@section('content')
<style>
    body { background: #1f2937 !important; }
    .content-wrapper { max-width: none !important; padding: 0 !important; }
</style>
<div class="fixed inset-0 flex items-center justify-center py-8 px-4 sm:px-6 lg:px-8" style="background-color: #1f2937;">
    <div class="w-full max-w-md">
        <!-- Logo and Branding -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/elitesacco.jpeg') }}" alt="Elite SACCO Logo" class="w-20 h-20 sm:w-24 sm:h-24 rounded-full shadow-2xl object-cover">
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2">Elite SACCO</h1>
            <p class="text-gray-300 text-sm sm:text-base">Your Trusted Savings & Loan Partner</p>
        </div>

        <!-- Login Card -->
        <div class="bg-gray-700/50 backdrop-blur-sm rounded-2xl shadow-2xl p-6 sm:p-8 space-y-6">
            <!-- Heading -->
            <div class="mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">Welcome Back</h2>
                <p class="text-gray-300 text-sm">Sign in to access your account</p>
            </div>

            <!-- Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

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
                            autocomplete="email" 
                            required
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="you@example.com"
                            value="{{ old('email') }}">
                    </div>
                    @error('email')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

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
                            autocomplete="current-password" 
                            required
                            class="w-full pl-12 pr-12 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="••••••••">
                        <button
                            type="button"
                            onclick="togglePassword('password', 'toggleIcon')"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-200 transition">
                            <i id="toggleIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Remember & Forgot Password -->
                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            id="remember" 
                            name="remember" 
                            type="checkbox"
                            class="w-4 h-4 bg-gray-600 rounded focus:ring-2 focus:ring-gray-500 cursor-pointer">
                        <span class="ml-3 text-sm text-gray-300">Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-gray-400 hover:text-gray-200 transition font-medium">
                        Forgot password?
                    </a>
                </div>

                <!-- Sign In Button -->
                <button 
                    type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-gray-600 to-gray-700 text-white font-bold rounded-lg hover:from-gray-700 hover:to-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 transition transform hover:scale-105 active:scale-95 shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                </button>
            </form>

            <!-- Divider -->
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-gray-700/50 text-gray-400">Don't have an account?</span>
                </div>
            </div>

            <!-- Register Link -->
            <a 
                href="{{ route('register') }}"
                class="w-full py-3 px-4 bg-gray-600/30 text-gray-200 font-bold rounded-lg hover:bg-gray-500/50 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 transition text-center block">
                <i class="fas fa-user-plus mr-2"></i>Create Account
            </a>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-gray-400 text-sm">
            <p>🔒 Your data is secure and encrypted</p>
            <p class="mt-2">Need help? <a href="#" class="text-gray-300 hover:text-white">Contact Support</a></p>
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
