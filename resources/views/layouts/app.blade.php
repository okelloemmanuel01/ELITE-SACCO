<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Elite SACCO')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    @if(auth()->check())
        <nav class="bg-white shadow-lg sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center space-x-2">
                        <img src="{{ asset('images/elitesacco.jpeg') }}" alt="Elite SACCO Logo" class="w-12 h-12 rounded-full shadow-lg object-cover">
                        <span class="text-lg font-bold text-gray-800 hidden sm:inline">Elite SACCO</span>
                    </div>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Dashboard</a>
                            <a href="{{ route('admin.memberships.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Memberships</a>
                            <a href="{{ route('admin.savings.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Savings</a>
                            <a href="{{ route('admin.loans.pending') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Loans</a>
                            @if(Route::has('admin.members.index'))
                                <a href="{{ route('admin.members.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Members</a>
                            @endif
                            <a href="{{ route('admin.referrals.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">
                                <i class="fas fa-gift"></i> Referrals
                            </a>
                        @else
                            @php
                                $approvedMembership = auth()->user()->memberships()
                                    ->where('registration_status', 'approved')
                                    ->first();
                            @endphp
                            @if($approvedMembership)
                                <a href="{{ route('member.dashboard') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Dashboard</a>
                                <a href="{{ route('member.membership.show') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Membership</a>
                                <a href="{{ route('member.savings.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Savings</a>
                                <a href="{{ route('member.loans.index') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Loans</a>
                                <a href="{{ route('member.referrals') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">
                                    <i class="fas fa-gift text-green-600"></i> Referrals
                                </a>
                            @else
                                <a href="{{ route('member.membership.show') }}" class="px-3 py-2 text-gray-700 hover:text-green-600 transition font-medium text-sm">Complete Registration</a>
                            @endif
                        @endif
                    </div>

                    <!-- Desktop User Menu -->
                    <div class="hidden md:flex items-center space-x-2">
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-green-600 flex items-center space-x-2 px-3 py-2">
                                <i class="fas fa-user-circle text-lg"></i>
                                <span class="text-sm font-medium">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            </button>
                            <div class="hidden group-hover:block absolute right-0 w-48 bg-white shadow-lg rounded-lg py-2 z-10">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 text-sm">Profile</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 text-sm">Edit Profile</a>
                                <a href="{{ route('profile.change-password') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 text-sm">Change Password</a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-red-50 text-sm font-medium">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center space-x-2">
                        <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-green-600 p-2">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation Menu -->
                <div id="mobileMenu" class="hidden md:hidden border-t border-gray-200">
                    <div class="px-2 pt-2 pb-3 space-y-1">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Dashboard</a>
                            <a href="{{ route('admin.memberships.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Memberships</a>
                            <a href="{{ route('admin.savings.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Savings</a>
                            <a href="{{ route('admin.loans.pending') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Loans</a>
                            @if(Route::has('admin.members.index'))
                                <a href="{{ route('admin.members.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Members</a>
                            @endif
                            <a href="{{ route('admin.referrals.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">
                                <i class="fas fa-gift"></i> Referrals
                            </a>
                        @else
                            @php
                                $approvedMembership = auth()->user()->memberships()
                                    ->where('registration_status', 'approved')
                                    ->first();
                            @endphp
                            @if($approvedMembership)
                                <a href="{{ route('member.dashboard') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Dashboard</a>
                                <a href="{{ route('member.membership.show') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Membership</a>
                                <a href="{{ route('member.savings.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Savings</a>
                                <a href="{{ route('member.loans.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Loans</a>
                                <a href="{{ route('member.referrals') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">
                                    <i class="fas fa-gift text-green-600"></i> Referrals
                                </a>
                            @else
                                <a href="{{ route('member.membership.show') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">Complete Registration</a>
                            @endif
                        @endif
                        
                        <hr class="my-2">
                        <a href="{{ route('profile.show') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                        <a href="{{ route('profile.change-password') }}" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded transition text-sm">
                            <i class="fas fa-lock"></i> Change Password
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-3 py-2 text-gray-700 hover:bg-red-50 rounded transition text-sm font-medium">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endif

    <div class="max-w-7xl mx-auto px-4 py-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.style.display='none';" class="text-green-700">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.style.display='none';" class="text-red-700">&times;</button>
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Close mobile menu when clicking on a link
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuLinks = document.querySelectorAll('#mobileMenu a, #mobileMenu button');
            mobileMenuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    document.getElementById('mobileMenu').classList.add('hidden');
                });
            });
        });
    </script>

    <!-- Floating WhatsApp Icon for Authenticated Users -->
    @auth
        <a href="https://chat.whatsapp.com/CRKS3icnA2G6rUmvR4KzEg" 
           target="_blank" 
           rel="noopener noreferrer"
           class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110 z-40"
           title="Join our WhatsApp community">
            <i class="fab fa-whatsapp text-2xl"></i>
        </a>
    @endauth

        <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-4 mt-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="flex items-center gap-2">
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256762910601" class="hover:text-white transition">+256 762 910 601</a>
                </div>
                <div class="text-center">
                    Developed by <span class="font-semibold text-white">Code-Div</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="https://wa.me/qr/EH6SNN3W2OUUL1" target="_blank" class="hover:text-green-400 transition" title="WhatsApp">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </a>
                    <a href="https://www.instagram.com/okello_emma01?igsh=cHIzY3J6bTFsbmRu" target="_blank" class="hover:text-pink-400 transition" title="Instagram">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
