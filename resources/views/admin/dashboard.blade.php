@extends('layouts.app')

@section('title', 'Admin Dashboard - Elite SACCO')

@section('content')
<div class="space-y-4 sm:space-y-6">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Admin Dashboard</h2>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
        <!-- Total Members -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Active Members</p>
                    <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ $totalMembers }}</p>
                </div>
                <i class="fas fa-users text-blue-500 text-lg sm:text-2xl"></i>
            </div>
        </div>

        <!-- Pending Memberships -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Pending</p>
                    <p class="text-2xl sm:text-3xl font-bold text-yellow-600">{{ $pendingMemberships }}</p>
                </div>
                <i class="fas fa-hourglass-half text-yellow-500 text-lg sm:text-2xl"></i>
            </div>
            @if($pendingMemberships > 0)
                <a href="{{ route('admin.memberships.index') }}" class="text-yellow-600 hover:text-yellow-800 text-xs sm:text-sm font-semibold mt-2 inline-block">Review →</a>
            @endif
        </div>

        <!-- Total Savings -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Total Savings</p>
                    <p class="text-2xl sm:text-3xl font-bold text-green-600">UGX <span class="text-lg sm:text-2xl">{{ number_format($totalSavings, 0) }}</span></p>
                </div>
                <i class="fas fa-piggy-bank text-green-500 text-lg sm:text-2xl"></i>
            </div>
        </div>

        <!-- Active Loans -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Outstanding Loans</p>
                    <p class="text-2xl sm:text-3xl font-bold text-purple-600">{{ $activeLoanCount }}</p>
                </div>
                <i class="fas fa-money-bill-wave text-purple-500 text-lg sm:text-2xl"></i>
            </div>
            <a href="{{ route('admin.loans.pending') }}" class="text-purple-600 hover:text-purple-800 text-xs sm:text-sm font-semibold mt-2 inline-block">Manage →</a>
        </div>

        <!-- Outstanding Loan Balance -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Outstanding Balance</p>
                    <p class="text-2xl sm:text-3xl font-bold text-red-600">UGX <span class="text-lg sm:text-2xl">{{ number_format($totalLoanAmount, 0) }}</span></p>
                </div>
                <i class="fas fa-chart-line text-red-500 text-lg sm:text-2xl"></i>
            </div>
        </div>

        <!-- Pending Repayments -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Pending Repayments</p>
                    <p class="text-2xl sm:text-3xl font-bold text-orange-600">{{ $pendingRepayments }}</p>
                </div>
                <i class="fas fa-credit-card text-orange-500 text-lg sm:text-2xl"></i>
            </div>
            @if($pendingRepayments > 0)
                <a href="{{ route('admin.loans.pending-repayments') }}" class="text-orange-600 hover:text-orange-800 text-xs sm:text-sm font-semibold mt-2 inline-block">Review →</a>
            @endif
        </div>

        <!-- Total Interest Earned -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm">Interest Earned</p>
                    <p class="text-2xl sm:text-3xl font-bold text-indigo-600">UGX <span class="text-lg sm:text-2xl">{{ number_format($totalInterestEarned, 0) }}</span></p>
                </div>
                <i class="fas fa-percentage text-indigo-500 text-lg sm:text-2xl"></i>
            </div>
            <a href="{{ route('admin.analytics.loans') }}" class="text-indigo-600 hover:text-indigo-800 text-xs sm:text-sm font-semibold mt-2 inline-block">View Details →</a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('admin.memberships.index') }}" class="bg-blue-50 hover:bg-blue-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-id-card text-blue-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">Approve Members</p>
            </a>
            <a href="{{ route('admin.savings.index') }}" class="bg-green-50 hover:bg-green-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-check-double text-green-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">Approve Savings</p>
            </a>
            <a href="{{ route('admin.loans.pending') }}" class="bg-purple-50 hover:bg-purple-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-thumbs-up text-purple-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">Approve Loans</p>
            </a>
            <a href="{{ route('admin.loans.pending-repayments') }}" class="bg-orange-50 hover:bg-orange-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-credit-card text-orange-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">Approve Repayments</p>
            </a>
            <a href="{{ route('admin.analytics.savings') }}" class="bg-indigo-50 hover:bg-indigo-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-chart-bar text-indigo-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">View Analytics</p>
            </a>
            <a href="{{ route('admin.referrals.withdrawals') }}" class="bg-blue-50 hover:bg-blue-100 rounded-lg p-4 text-center transition">
                <i class="fas fa-money-bill-wave text-blue-600 text-2xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-800">Withdrawals</p>
            </a>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Member Reports</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('admin.reports.members-savings') }}" class="bg-gradient-to-r from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 rounded-lg p-6 transition">
                <i class="fas fa-piggy-bank text-green-600 text-3xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 mb-1">Members Savings Report</h4>
                <p class="text-sm text-gray-600">View all members with their total savings, approved and pending amounts</p>
                <span class="text-green-600 font-semibold text-sm mt-3 inline-block">View Report →</span>
            </a>
            <a href="{{ route('admin.reports.members-loans') }}" class="bg-gradient-to-r from-red-50 to-pink-50 hover:from-red-100 hover:to-pink-100 rounded-lg p-6 transition">
                <i class="fas fa-file-invoice-dollar text-red-600 text-3xl mb-3"></i>
                <h4 class="font-semibold text-gray-800 mb-1">Members Loans Report</h4>
                <p class="text-sm text-gray-600">View all members with their total loans, amounts paid and outstanding balance</p>
                <span class="text-red-600 font-semibold text-sm mt-3 inline-block">View Report →</span>
            </a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pending Approvals</h3>
            <div class="space-y-3">
                @if($pendingMemberships > 0)
                    <div class="flex justify-between items-center p-3 bg-yellow-50 rounded">
                        <span class="text-gray-800">{{ $pendingMemberships }} membership fee(s) pending</span>
                        <a href="{{ route('admin.memberships.index') }}" class="text-yellow-600 font-semibold">Review</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">System Information</h3>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex justify-between">
                    <span>Current Year</span>
                    <span class="font-semibold text-gray-800">{{ $currentYear }}</span>
                </div>
                <div class="flex justify-between">
                    <span>System Status</span>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 rounded font-semibold">Active</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
