@extends('layouts.app')

@section('title', 'My Loans - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">My Loans</h2>
        </div>

        <!-- Active Loans -->
        @if($activeLoans->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-8">
                @foreach($activeLoans as $loan)
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 border-l-4 border-l-green-500 p-4 sm:p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-800">
                                {{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }} Loan
                            </h3>
                            <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-semibold bg-green-100 text-green-800">Active</span>
                        </div>

                        <div class="space-y-2 sm:space-y-3 mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Principal Amount</span>
                                <span class="font-semibold text-gray-800 text-xs sm:text-sm">UGX {{ number_format($loan->principal_amount, 0) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Interest Rate</span>
                                <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $loan->interest_rate }}%</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Total Amount</span>
                                <span class="font-semibold text-gray-800 text-xs sm:text-sm">UGX {{ number_format($loan->total_amount, 0) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Amount Paid</span>
                                <span class="font-semibold text-green-600 text-xs sm:text-sm">UGX {{ number_format($loan->amount_paid, 0) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Balance</span>
                                <span class="font-semibold text-red-600 text-xs sm:text-sm">UGX {{ number_format($loan->balance, 0) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 text-xs sm:text-sm">Due Date</span>
                                <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $loan->due_date->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="w-full bg-gray-200 rounded-full h-2 mb-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($loan->amount_paid / $loan->total_amount) * 100 }}%"></div>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-600 mb-4">{{ round(($loan->amount_paid / $loan->total_amount) * 100) }}% paid</p>

                        <a href="{{ route('member.loans.show', $loan) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-center transition text-sm sm:text-base">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- All Loans -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800">All Loans</h3>
                <a href="{{ route('member.loans.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 sm:px-6 py-2 rounded-lg font-semibold flex items-center justify-center gap-2 transition text-sm sm:text-base">
                    <i class="fas fa-plus"></i> New Loan
                </a>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Interest</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Applied</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($allLoans as $loan)
                            <tr class="hover:bg-gray-50 transition cursor-pointer" onclick="window.location.href='{{ route('member.loans.show', $loan) }}'">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</td>
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">UGX {{ number_format($loan->principal_amount, 0) }}</td>
                                <td class="px-6 py-4 text-sm">{{ $loan->interest_rate }}%</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($loan->status === 'approved')
                                            bg-blue-100 text-blue-800
                                        @elseif($loan->status === 'active')
                                            bg-green-100 text-green-800
                                        @elseif($loan->status === 'completed')
                                            bg-gray-100 text-gray-800
                                        @elseif($loan->status === 'rejected')
                                            bg-red-100 text-red-800
                                        @else
                                            bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $loan->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No loans yet</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($allLoans as $loan)
                    <a href="{{ route('member.loans.show', $loan) }}" class="block p-4 sm:p-6 hover:bg-gray-50 transition">
                        <!-- Loan Type and Status Header -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-gray-700 font-semibold text-sm">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }} Loan</p>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($loan->status === 'approved')
                                    bg-blue-100 text-blue-800
                                @elseif($loan->status === 'active')
                                    bg-green-100 text-green-800
                                @elseif($loan->status === 'completed')
                                    bg-gray-100 text-gray-800
                                @elseif($loan->status === 'rejected')
                                    bg-red-100 text-red-800
                                @else
                                    bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($loan->status) }}
                            </span>
                        </div>

                        <!-- Amount and Interest Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-4 pb-4 border-b border-gray-200">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Amount</p>
                                <p class="text-sm font-bold text-gray-800 mt-1">UGX {{ number_format($loan->principal_amount, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Interest</p>
                                <p class="text-sm font-bold text-gray-800 mt-1">{{ $loan->interest_rate }}%</p>
                            </div>
                        </div>

                        <!-- Total and Applied Date -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Amount</p>
                                <p class="text-sm font-bold text-gray-800 mt-1">UGX {{ number_format($loan->total_amount, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Applied Date</p>
                                <p class="text-sm font-bold text-gray-800 mt-1">{{ $loan->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No loans yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $allLoans->links() }}
        </div>
    </div>
</div>
@endsection
