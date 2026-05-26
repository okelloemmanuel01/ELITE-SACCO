@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-2">Referral Analytics</h1>
            <p class="text-gray-600 text-sm sm:text-base">Comprehensive referral program insights</p>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Total Referrals</h3>
                    <i class="fas fa-users text-blue-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total_referrals'] }}</p>
                <p class="text-gray-600 text-xs sm:text-sm mt-2">{{ $stats['approved_referrals'] }} approved</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Bonuses Awarded</h3>
                    <i class="fas fa-money-bill text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['total_bonuses_awarded']) }}</p>
                <p class="text-gray-600 text-xs sm:text-sm mt-2">UGX</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Avg. Bonus</h3>
                    <i class="fas fa-chart-line text-purple-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['average_bonus']) }}</p>
                <p class="text-gray-600 text-xs sm:text-sm mt-2">UGX per referral</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Pending Bonuses</h3>
                    <i class="fas fa-hourglass text-yellow-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['total_bonuses_pending']) }}</p>
                <p class="text-gray-600 text-xs sm:text-sm mt-2">UGX</p>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 mb-8">
            <!-- Referral Status -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-6">Referral Status Distribution</h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-green-600 font-semibold text-sm">Approved</span>
                            <span class="text-gray-800 font-bold text-sm">{{ $stats['approved_referrals'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $stats['total_referrals'] > 0 ? ($stats['approved_referrals'] / $stats['total_referrals'] * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-blue-600 font-semibold text-sm">Pending</span>
                            <span class="text-gray-800 font-bold text-sm">{{ $stats['pending_referrals'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['total_referrals'] > 0 ? ($stats['pending_referrals'] / $stats['total_referrals'] * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-red-600 font-semibold text-sm">Rejected</span>
                            <span class="text-gray-800 font-bold text-sm">{{ $stats['rejected_referrals'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ $stats['total_referrals'] > 0 ? ($stats['rejected_referrals'] / $stats['total_referrals'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversion Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 mb-6">Program Summary</h2>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 font-semibold text-sm">Conversion Rate</span>
                        <span class="text-green-600 font-bold text-lg">
                            {{ $stats['total_referrals'] > 0 ? round(($stats['approved_referrals'] / $stats['total_referrals']) * 100) : 0 }}%
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 font-semibold text-sm">Referrals per Member</span>
                        <span class="text-green-600 font-bold text-lg">
                            {{ $stats['total_referrals'] > 0 && count($topReferrers) > 0 ? round($stats['total_referrals'] / count($topReferrers), 1) : 0 }}
                        </span>
                    </div>
                    <div class="pt-4 border-t border-gray-300 mt-4">
                        <p class="text-xs sm:text-sm text-gray-700">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            Active referral program incentivizing member growth
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Referrers -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-trophy text-yellow-600"></i> Top Referrers
                </h2>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Referrals</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Bonus Earned</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($topReferrers as $index => $referrer)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    @if($index === 0)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 font-bold text-sm">🥇</span>
                                    @elseif($index === 1)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-300 text-gray-700 font-bold text-sm">🥈</span>
                                    @elseif($index === 2)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-100 text-orange-700 font-bold text-sm">🥉</span>
                                    @else
                                        <span class="text-gray-600 font-bold text-sm">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-green-100 border border-green-300 flex items-center justify-center text-sm">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-800 font-medium text-sm">{{ $referrer->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300">
                                        <i class="fas fa-users"></i> {{ $referrer->referrals_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-600 font-bold text-sm">{{ number_format($referrer->referrals_count * 5000) }} UGX</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <p class="text-sm">No referrers yet</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($topReferrers as $index => $referrer)
                    <div class="p-4 sm:p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3 flex-1">
                                @if($index === 0)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 font-bold text-sm flex-shrink-0">🥇</span>
                                @elseif($index === 1)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-300 text-gray-700 font-bold text-sm flex-shrink-0">🥈</span>
                                @elseif($index === 2)
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-100 text-orange-700 font-bold text-sm flex-shrink-0">🥉</span>
                                @else
                                    <span class="text-gray-600 font-bold text-sm flex-shrink-0">#{{ $index + 1 }}</span>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="text-gray-800 font-semibold text-sm">{{ $referrer->name }}</p>
                                    <p class="text-gray-600 text-xs">Member ID: #{{ $referrer->id }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Referrals</p>
                                <p class="text-gray-800 font-bold text-sm mt-1">{{ $referrer->referrals_count }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Bonus Earned</p>
                                <p class="text-green-600 font-bold text-xs mt-1">{{ number_format($referrer->referrals_count * 5000) }} UGX</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-600 text-sm">No referrers yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Referrals -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Recent Referrals</h2>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Referrer</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">New Member</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentReferrals as $referral)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <span class="text-gray-800 font-medium text-sm">{{ $referral->referrer->name }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 text-sm">{{ $referral->referee->name }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $referral->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    @if($referral->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    @elseif($referral->status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300">
                                            <i class="fas fa-hourglass"></i> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <p class="text-sm">No recent referrals</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($recentReferrals as $referral)
                    <div class="p-4 sm:p-6">
                        <div class="mb-4">
                            <p class="text-gray-800 font-semibold text-sm">{{ $referral->referrer->name }}</p>
                            <p class="text-gray-600 text-xs mt-1">Referred: {{ $referral->referee->name }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $referral->created_at->format('M d, Y') }}</p>
                            </div>
                            @if($referral->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300">
                                    <i class="fas fa-check-circle"></i> Approved
                                </span>
                            @elseif($referral->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300">
                                    <i class="fas fa-hourglass"></i> Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-600 text-sm">No recent referrals</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
