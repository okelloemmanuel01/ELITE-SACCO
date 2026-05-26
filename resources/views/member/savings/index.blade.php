@extends('layouts.app')

@section('title', 'My Savings - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Savings (Approved)</p>
                        <p class="text-2xl sm:text-3xl font-bold text-green-600 mt-2">UGX {{ number_format($totalSavings, 0) }}</p>
                    </div>
                    <i class="fas fa-piggy-bank text-green-500 text-lg sm:text-2xl"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-xs sm:text-sm font-semibold">Pending Approval</p>
                        <p class="text-2xl sm:text-3xl font-bold text-yellow-600 mt-2">UGX {{ number_format($pendingSavings, 0) }}</p>
                    </div>
                    <i class="fas fa-clock text-yellow-500 text-lg sm:text-2xl"></i>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-600 text-xs sm:text-sm font-semibold">Savings Count</p>
                        <p class="text-2xl sm:text-3xl font-bold text-blue-600 mt-2">{{ $savings->count() }}</p>
                    </div>
                    <i class="fas fa-chart-bar text-blue-500 text-lg sm:text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">My Savings - {{ $currentYear }}</h2>
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('member.savings.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold flex items-center justify-center gap-2 transition text-sm sm:text-base">
                    <i class="fas fa-plus"></i> New Saving
                </a>
                <a href="{{ route('member.savings.history') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold flex items-center justify-center gap-2 transition text-sm sm:text-base">
                    <i class="fas fa-history"></i> History
                </a>
            </div>
        </div>

        <!-- Savings Table/Cards -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Week</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($savings as $saving)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm">Week {{ $saving->week_number }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">UGX {{ number_format($saving->amount, 0) }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($saving->status === 'approved')
                                            bg-green-100 text-green-800
                                        @elseif($saving->status === 'rejected')
                                            bg-red-100 text-red-800
                                        @else
                                            bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($saving->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $saving->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No savings recorded yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($savings as $saving)
                    <div class="p-4 sm:p-6">
                        <!-- Week and Status Header -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-gray-700 font-semibold text-sm">Week {{ $saving->week_number }}</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($saving->status === 'approved')
                                    bg-green-100 text-green-800
                                @elseif($saving->status === 'rejected')
                                    bg-red-100 text-red-800
                                @else
                                    bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($saving->status) }}
                            </span>
                        </div>

                        <!-- Amount -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <p class="text-gray-600 text-xs font-semibold">Amount</p>
                            <p class="text-lg sm:text-xl font-bold text-green-600 mt-1">UGX {{ number_format($saving->amount, 0) }}</p>
                        </div>

                        <!-- Method and Date Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Payment Method</p>
                                <p class="text-gray-800 text-xs mt-1">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $saving->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No savings recorded yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
