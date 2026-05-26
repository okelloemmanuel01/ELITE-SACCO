@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-2">Referrals Management</h1>
                <p class="text-gray-600 text-sm sm:text-base">Track and manage member referrals</p>
            </div>
            <a href="{{ route('admin.referrals.analytics') }}" class="mt-4 sm:mt-0 px-4 sm:px-6 py-2 sm:py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition text-sm sm:text-base">
                <i class="fas fa-chart-bar mr-2"></i>Analytics
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Total Referrals</h3>
                    <i class="fas fa-users text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Approved</h3>
                    <i class="fas fa-check-circle text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['approved'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Pending</h3>
                    <i class="fas fa-hourglass text-blue-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['pending'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Rejected</h3>
                    <i class="fas fa-times-circle text-red-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-8">
            <div class="flex flex-wrap gap-2 sm:gap-4 overflow-x-auto">
                <a href="{{ route('admin.referrals.index') }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ !request('status') ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    All Referrals
                </a>
                <a href="{{ route('admin.referrals.index', ['status' => 'approved']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'approved' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Approved
                </a>
                <a href="{{ route('admin.referrals.index', ['status' => 'pending']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'pending' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Pending
                </a>
                <a href="{{ route('admin.referrals.index', ['status' => 'rejected']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Rejected
                </a>
                <a href="{{ route('admin.referrals.bonuses') }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition">
                    <i class="fas fa-gift mr-2"></i>Bonuses
                </a>
                <a href="{{ route('admin.referrals.withdrawals') }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                    <i class="fas fa-money-bill-wave mr-2"></i>Withdrawals
                </a>
            </div>
        </div>

        <!-- Referrals Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Referrals List</h2>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Referrer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Referred User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Bonus</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($referrals as $referral)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-green-100 border border-green-300 flex items-center justify-center text-sm">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-800 font-medium text-sm">
                                            {{ $referral->referrer ? $referral->referrer->name : 'Deleted User' }}
                                            @if($referral->referrer && $referral->referrer->trashed())
                                                <span class="text-xs text-red-500 ml-1">(Deleted)</span>
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 text-sm">
                                        {{ $referral->referee ? $referral->referee->name : 'Deleted User' }}
                                        @if($referral->referee && $referral->referee->trashed())
                                            <span class="text-xs text-red-500 ml-1">(Deleted)</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono text-gray-600 text-sm">{{ $referral->code }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $referral->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($referral->status === 'approved')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    @elseif($referral->status === 'pending')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300">
                                            <i class="fas fa-hourglass"></i> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($referral->bonus)
                                        @if($referral->bonus->isAwarded())
                                            <span class="text-green-600 font-semibold">✓ Awarded</span>
                                        @else
                                            <span class="text-yellow-600 font-semibold">⏳ Pending</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">--</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.referrals.show', $referral) }}" class="text-green-600 hover:text-green-700 font-medium text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                        <p>No referrals found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($referrals as $referral)
                    <div class="p-4 sm:p-6">
                        <!-- Header: Referrer and Status -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-2 flex-1">
                                <div class="w-8 h-8 rounded-full bg-green-100 border border-green-300 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-green-600 text-xs"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-gray-800 font-semibold text-sm">
                                        {{ $referral->referrer ? $referral->referrer->name : 'Deleted User' }}
                                        @if($referral->referrer && $referral->referrer->trashed())
                                            <span class="text-xs text-red-500 ml-1">(Deleted)</span>
                                        @endif
                                    </p>
                                    <p class="text-gray-600 text-xs">Referrer ID: #{{ $referral->referrer ? $referral->referrer->id : 'N/A' }}</p>
                                </div>
                            </div>
                            @if($referral->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300 flex-shrink-0">
                                    <i class="fas fa-check-circle"></i> Approved
                                </span>
                            @elseif($referral->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300 flex-shrink-0">
                                    <i class="fas fa-hourglass"></i> Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300 flex-shrink-0">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            @endif
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Referred User</p>
                                <p class="text-gray-800 text-xs mt-1">
                                    {{ $referral->referee ? $referral->referee->name : 'Deleted User' }}
                                    @if($referral->referee && $referral->referee->trashed())
                                        <span class="text-xs text-red-500 ml-1">(Deleted)</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Code</p>
                                <p class="font-mono text-gray-600 text-xs mt-1">{{ $referral->code }}</p>
                            </div>
                        </div>

                        <!-- Bonus and Date -->
                        <div class="grid grid-cols-2 gap-3 mb-4 pb-4 border-b border-gray-200">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Bonus</p>
                                @if($referral->bonus)
                                    @if($referral->bonus->isAwarded())
                                        <p class="text-green-600 font-semibold text-xs mt-1">✓ Awarded</p>
                                    @else
                                        <p class="text-yellow-600 font-semibold text-xs mt-1">⏳ Pending</p>
                                    @endif
                                @else
                                    <p class="text-gray-400 text-xs mt-1">--</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $referral->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <a href="{{ route('admin.referrals.show', $referral) }}" class="block w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold text-sm rounded-lg transition text-center">
                            <i class="fas fa-eye mr-1"></i>View Details
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No referrals found.</p>
                    </div>
                @endforelse
            </div>

            @if($referrals->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
                    {{ $referrals->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
