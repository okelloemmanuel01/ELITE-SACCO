@extends('layouts.app')

@section('title', 'Member Dashboard - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6">
        <!-- Member Info Card -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-green-100 border-2 border-green-300 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
                    <p class="text-xs sm:text-sm text-gray-600">{{ Auth::user()->email }}</p>
                    <p class="text-xs sm:text-sm text-gray-600">{{ Auth::user()->phone }}</p>
                </div>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold mb-1">Welcome, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
            <p class="text-xs sm:text-sm text-green-100">Manage your membership, savings, and loans</p>
        </div>

        <!-- Status Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
            <!-- Membership Status -->
            <div class="bg-white rounded-lg shadow-sm sm:shadow p-3 sm:p-4 border-l-4 border-green-600">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-600">Membership</h3>
                    <i class="fas fa-check-circle text-green-600 text-base sm:text-lg"></i>
                </div>
                <p class="text-base sm:text-xl font-bold text-gray-800">{{ $membership ? ucfirst($membership->registration_status) : 'N/A' }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $currentYear }}</p>
            </div>

            <!-- Total Savings -->
            <div class="bg-white rounded-lg shadow-sm sm:shadow p-3 sm:p-4 border-l-4 border-blue-600">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-600">Savings</h3>
                    <i class="fas fa-piggy-bank text-blue-600 text-base sm:text-lg"></i>
                </div>
                <p class="text-base sm:text-xl font-bold text-gray-800">UGX {{ number_format($totalSavings, 0) }}</p>
                <p class="text-xs text-gray-500 mt-1">Approved</p>
            </div>

            <!-- Pending Savings -->
            <div class="bg-white rounded-lg shadow-sm sm:shadow p-3 sm:p-4 border-l-4 border-yellow-600">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-600">Pending</h3>
                    <i class="fas fa-hourglass-half text-yellow-600 text-base sm:text-lg"></i>
                </div>
                <p class="text-base sm:text-xl font-bold text-gray-800">UGX {{ number_format($pendingSavings, 0) }}</p>
                <p class="text-xs text-gray-500 mt-1">Awaiting</p>
            </div>

            <!-- Active Loans -->
            <div class="bg-white rounded-lg shadow-sm sm:shadow p-3 sm:p-4 border-l-4 border-red-600">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="text-xs font-semibold text-gray-600">Balance</h3>
                    <i class="fas fa-file-invoice-dollar text-red-600 text-base sm:text-lg"></i>
                </div>
                <p class="text-base sm:text-xl font-bold text-gray-800">UGX {{ number_format($outstandingBalance, 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">Loans to repay</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4">
            <!-- Add Savings -->
            <a href="{{ route('member.savings.create') }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-3 sm:p-6 text-center group border border-gray-200">
                <div class="text-2xl sm:text-4xl text-blue-600 mb-2 sm:mb-3 group-hover:scale-110 transition transform">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1 text-xs sm:text-base">Add Savings</h4>
                <p class="text-xs text-gray-600">Contribute</p>
            </a>

            <!-- Apply for Loan -->
            <a href="{{ route('member.loans.create') }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-3 sm:p-6 text-center group border border-gray-200">
                <div class="text-2xl sm:text-4xl text-red-600 mb-2 sm:mb-3 group-hover:scale-110 transition transform">
                    <i class="fas fa-handshake"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1 text-xs sm:text-base">Apply for Loan</h4>
                <p class="text-xs text-gray-600">Request</p>
            </a>

            <!-- View Loans -->
            <a href="{{ route('member.loans.index') }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-3 sm:p-6 text-center group border border-gray-200">
                <div class="text-2xl sm:text-4xl text-green-600 mb-2 sm:mb-3 group-hover:scale-110 transition transform">
                    <i class="fas fa-eye"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1 text-xs sm:text-base">View Loans</h4>
                <p class="text-xs text-gray-600">Status</p>
            </a>

            <!-- Referral Program -->
            <a href="{{ route('member.referrals') }}" class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg shadow hover:shadow-lg transition p-3 sm:p-6 text-center group border-2 border-green-200">
                <div class="text-2xl sm:text-4xl text-green-600 mb-2 sm:mb-3 group-hover:scale-110 transition transform">
                    <i class="fas fa-gift"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1 text-xs sm:text-base">Earn Bonus</h4>
                <p class="text-xs text-gray-600">Invite friends</p>
            </a>
        </div>
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border-2 border-green-200">
                <h3 class="text-base sm:text-lg font-bold text-green-800 mb-3 sm:mb-4">
                    <i class="fas fa-gift text-green-600 mr-2"></i>
                    Referral Program
                </h3>
                <div class="space-y-2 sm:space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between py-1 sm:py-2 border-b border-green-200">
                        <span class="text-green-700">Your Referrals</span>
                        <span class="font-bold text-green-600">
                            @php
                                try {
                                    $referralCount = Auth::user()->referrals()->where('status', 'approved')->count();
                                } catch (\Exception $e) {
                                    $referralCount = 0;
                                }
                            @endphp
                            {{ $referralCount }}
                        </span>
                    </div>
                    <div class="flex justify-between py-1 sm:py-2 border-b border-green-200">
                        <span class="text-green-700">Bonuses Earned</span>
                        <span class="font-bold text-green-600">
                            @php
                                try {
                                    $totalBonus = Auth::user()->referralBonuses()->where('status', 'awarded')->sum('amount');
                                } catch (\Exception $e) {
                                    $totalBonus = 0;
                                }
                            @endphp
                            UGX {{ number_format($totalBonus, 0) }}
                        </span>
                    </div>
                    <div class="flex justify-between py-1 sm:py-2 border-b border-green-200">
                        <span class="text-green-700">Pending Bonuses</span>
                        <span class="font-bold text-yellow-600">
                            @php
                                try {
                                    $pendingBonus = Auth::user()->referralBonuses()->where('status', 'pending')->sum('amount');
                                } catch (\Exception $e) {
                                    $pendingBonus = 0;
                                }
                            @endphp
                            UGX {{ number_format($pendingBonus, 0) }}
                        </span>
                    </div>
                    <a href="{{ route('member.referrals') }}" class="block mt-3 sm:mt-4 pt-2 sm:pt-3 text-center text-green-600 hover:text-green-700 font-semibold border-t border-green-200">
                        <i class="fas fa-arrow-right mr-1"></i>View Referral Details
                    </a>
                </div>
            </div>
        @catch (\Exception $e)
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border-2 border-green-200">
                <h3 class="text-base sm:text-lg font-bold text-green-800 mb-3 sm:mb-4">
                    <i class="fas fa-gift text-green-600 mr-2"></i>
                    Referral Program
                </h3>
                <p class="text-gray-600 text-xs sm:text-sm">Referral system is being initialized. Please refresh the page.</p>
            </div>
        @endcatch
        </div>

        <!-- Navigation Help -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg sm:rounded-xl p-4 sm:p-6">
            <h4 class="font-semibold text-blue-900 mb-3 text-sm sm:text-base">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Quick Navigation
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3 text-xs sm:text-sm">
                <a href="{{ route('member.savings.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    <i class="fas fa-chevron-right mr-1"></i>View All Savings
                </a>
                <a href="{{ route('member.loans.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    <i class="fas fa-chevron-right mr-1"></i>View All Loans
                </a>
                <a href="{{ route('profile.show') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    <i class="fas fa-chevron-right mr-1"></i>View Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
