@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between">
            <div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-2">Referral Bonuses</h1>
                <p class="text-gray-600 text-sm sm:text-base">Track and award member bonuses</p>
            </div>
            <a href="{{ route('admin.referrals.index') }}" class="mt-4 sm:mt-0 px-4 sm:px-6 py-2 sm:py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition text-sm sm:text-base">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
            <a href="{{ route('admin.referrals.withdrawals') }}" class="mt-4 sm:mt-0 ml-2 px-4 sm:px-6 py-2 sm:py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition text-sm sm:text-base">
                <i class="fas fa-money-bill-wave mr-2"></i>Withdrawals
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Pending Bonuses</h3>
                    <i class="fas fa-hourglass text-yellow-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total_pending'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Awarded</h3>
                    <i class="fas fa-check-circle text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total_awarded'] }}</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Total Awarded Amount</h3>
                    <i class="fas fa-money-bill text-green-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ number_format($stats['total_bonus_amount']) }}</p>
                <p class="text-gray-500 text-xs mt-2">UGX</p>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-gray-600 text-xs sm:text-sm font-semibold">Cancelled</h3>
                    <i class="fas fa-times-circle text-red-600 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total_cancelled'] }}</p>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-8">
            <div class="flex flex-wrap gap-2 sm:gap-4 overflow-x-auto">
                <a href="{{ route('admin.referrals.bonuses') }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ !request('status') ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    All Bonuses
                </a>
                <a href="{{ route('admin.referrals.bonuses', ['status' => 'pending']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'pending' ? 'bg-yellow-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Pending
                </a>
                <a href="{{ route('admin.referrals.bonuses', ['status' => 'awarded']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'awarded' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Awarded
                </a>
                <a href="{{ route('admin.referrals.bonuses', ['status' => 'cancelled']) }}" class="px-3 sm:px-4 py-2 rounded-lg font-semibold text-sm {{ request('status') === 'cancelled' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }} transition">
                    Cancelled
                </a>
            </div>
        </div>

        <!-- Bonuses Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Bonuses List</h2>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Referred User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($bonuses as $bonus)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-green-100 border border-green-300 flex items-center justify-center text-sm">
                                            <i class="fas fa-user text-green-600"></i>
                                        </div>
                                        <span class="text-gray-800 font-medium text-sm">{{ $bonus->member->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 text-sm">{{ $bonus->referral->referee->name }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-600 font-bold text-sm">{{ number_format($bonus->amount) }} UGX</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($bonus->status === 'awarded')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300">
                                            <i class="fas fa-check-circle"></i> Awarded
                                        </span>
                                    @elseif($bonus->status === 'pending')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 border border-yellow-300">
                                            <i class="fas fa-hourglass"></i> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300">
                                            <i class="fas fa-times-circle"></i> Cancelled
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $bonus->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($bonus->status === 'pending')
                                        <form action="{{ route('admin.referrals.award-bonus', $bonus) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-green-600 hover:text-green-700 font-medium text-sm" onclick="return confirm('Award this bonus?')">
                                                <i class="fas fa-award mr-1"></i>Award
                                            </button>
                                        </form>
                                    @elseif($bonus->status !== 'cancelled')
                                        <span class="text-gray-400 text-sm">--</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                        <p>No bonuses found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($bonuses as $bonus)
                    <div class="p-4 sm:p-6">
                        <!-- Header: Member and Status -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-2 flex-1">
                                <div class="w-8 h-8 rounded-full bg-green-100 border border-green-300 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-green-600 text-xs"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-gray-800 font-semibold text-sm">{{ $bonus->member->name }}</p>
                                    <p class="text-gray-600 text-xs">Member ID: #{{ $bonus->member->id }}</p>
                                </div>
                            </div>
                            @if($bonus->status === 'awarded')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-300 flex-shrink-0">
                                    <i class="fas fa-check-circle"></i> Awarded
                                </span>
                            @elseif($bonus->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 border border-yellow-300 flex-shrink-0">
                                    <i class="fas fa-hourglass"></i> Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-300 flex-shrink-0">
                                    <i class="fas fa-times-circle"></i> Cancelled
                                </span>
                            @endif
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Referred User</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $bonus->referral->referee->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Amount</p>
                                <p class="text-green-600 font-bold text-xs mt-1">{{ number_format($bonus->amount) }} UGX</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $bonus->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        @if($bonus->status === 'pending')
                            <form action="{{ route('admin.referrals.award-bonus', $bonus) }}" method="POST" class="w-full">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold text-sm rounded-lg transition" onclick="return confirm('Award this bonus?')">
                                    <i class="fas fa-award mr-1"></i>Award Bonus
                                </button>
                            </form>
                        @elseif($bonus->status !== 'cancelled')
                            <button disabled class="w-full px-4 py-2 bg-gray-200 text-gray-400 font-semibold text-sm rounded-lg cursor-not-allowed">
                                <i class="fas fa-check mr-1"></i>Already Processed
                            </button>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No bonuses found.</p>
                    </div>
                @endforelse
            </div>

            @if($bonuses->hasPages())
                <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
                    {{ $bonuses->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
