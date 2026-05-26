@extends('layouts.app')

@section('title', 'Savings Analytics - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Savings Analytics</h2>
            <p class="text-gray-600 text-sm sm:text-base">Top savers performance metrics for {{ $currentYear }}</p>
        </div>

        <!-- Top Savers Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">Top Savers ({{ $currentYear }})</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Member Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Total Savings</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Number of Deposits</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($memberSavings as $index => $saving)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    @if($index + 1 == 1)
                                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-semibold text-sm">🥇 1st</span>
                                    @elseif($index + 1 == 2)
                                        <span class="inline-block bg-gray-200 text-gray-800 px-3 py-1 rounded-full font-semibold text-sm">🥈 2nd</span>
                                    @elseif($index + 1 == 3)
                                        <span class="inline-block bg-orange-100 text-orange-800 px-3 py-1 rounded-full font-semibold text-sm">🥉 3rd</span>
                                    @else
                                        <span class="font-semibold text-sm text-gray-700">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ $saving->user->name }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600 text-sm">UGX {{ number_format($saving->total, 0) }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ \App\Models\Saving::where('user_id', $saving->user_id)->where('status', 'approved')->where('savings_year', $currentYear)->count() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No savings data available</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($memberSavings as $index => $saving)
                    <div class="p-4 sm:p-6">
                        <!-- Rank and Member -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                @if($index + 1 == 1)
                                    <span class="inline-block bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-semibold text-xs mb-2">🥇 1st</span>
                                @elseif($index + 1 == 2)
                                    <span class="inline-block bg-gray-200 text-gray-800 px-2 py-1 rounded-full font-semibold text-xs mb-2">🥈 2nd</span>
                                @elseif($index + 1 == 3)
                                    <span class="inline-block bg-orange-100 text-orange-800 px-2 py-1 rounded-full font-semibold text-xs mb-2">🥉 3rd</span>
                                @else
                                    <span class="inline-block bg-gray-100 text-gray-700 px-2 py-1 rounded-full font-semibold text-xs mb-2">#{{ $index + 1 }}</span>
                                @endif
                                <p class="text-gray-800 font-semibold text-sm">{{ $saving->user->name }}</p>
                            </div>
                        </div>

                        <!-- Savings Details Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Savings</p>
                                <p class="text-green-600 font-bold text-sm sm:text-base mt-1">UGX {{ number_format($saving->total, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Deposits</p>
                                <p class="text-gray-800 font-bold text-sm sm:text-base mt-1">{{ \App\Models\Saving::where('user_id', $saving->user_id)->where('status', 'approved')->where('savings_year', $currentYear)->count() }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No savings data available</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
                {{ $memberSavings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
