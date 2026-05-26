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
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-gray-500 to-gray-600 rounded-full flex items-center justify-center shadow-2xl">
                    <i class="fas fa-key text-white text-3xl sm:text-4xl"></i>
                </div>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2">Reset Password</h1>
            <p class="text-gray-300 text-sm sm:text-base">Enter your new password below</p>
        </div>

        <!-- Reset Password Card -->
        <div class="bg-gray-700/50 backdrop-blur-sm rounded-2xl shadow-2xl p-6 sm:p-8 space-y-6">
            <!-- Form -->
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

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
                            value="{{ old('email', $request->email) }}">
                    </div>
                    @error('email')
                        <p class="text-red-300 text-sm mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-200 mb-2">New Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input 
                            id="password" 
                            name="password" 
                            type="password" 
                            required
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="••••••••">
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
                            class="w-full pl-12 pr-4 py-3 bg-gray-600/50 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 transition"
                            placeholder="••••••••">
                    </div>
                </div>

                <!-- Reset Password Button -->
                <button 
                    type="submit"
                    class="w-full py-3 px-4 bg-gradient-to-r from-gray-600 to-gray-700 text-white font-bold rounded-lg hover:from-gray-700 hover:to-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 transition transform hover:scale-105 active:scale-95 shadow-lg">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </button>
            </form>

            <!-- Divider -->
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-gray-700/50 text-gray-400">Remember your password?</span>
                </div>
            </div>

            <!-- Sign In Link -->
            <a 
                href="{{ route('login') }}"
                class="w-full py-3 px-4 bg-gray-600/30 text-gray-200 font-bold rounded-lg hover:bg-gray-500/50 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-500 transition text-center block">
                <i class="fas fa-sign-in-alt mr-2"></i>Sign In Here
            </a>
        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center text-gray-400 text-sm">
            <p>🔒 Your password reset is secure and encrypted</p>
        </div>
    </div>
</div>
@endsection
