@extends('layouts.app')

@section('title', 'Loan Analytics - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Loan Analytics</h2>
            <p class="text-gray-600 text-sm sm:text-base">Loan performance and member borrowing metrics</p>
        </div>

        <!-- Loan Statistics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Loans</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-600 mt-2">{{ $totalLoans }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Approved Loans</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600 mt-2">{{ $approvedLoans }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Active Loans</p>
                <p class="text-2xl sm:text-3xl font-bold text-purple-600 mt-2">{{ $activeLoans }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold">Completed Loans</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-600 mt-2">{{ $completedLoans }}</p>
            </div>
        </div>

        <!-- Interest Analytics -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Interest Summary -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Interest Analytics</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm font-semibold">Total Interest Earned</span>
                        <span class="text-green-600 font-bold text-sm">UGX {{ number_format($interestAnalytics['total_interest_earned'], 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">From Completed Loans ({{ $interestAnalytics['completed_loans_count'] }})</span>
                        <span class="text-green-700 font-semibold text-sm">UGX {{ number_format($interestAnalytics['interest_from_completed_loans'], 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">From Active Loans ({{ $interestAnalytics['active_loans_count'] }})</span>
                        <span class="text-blue-600 font-semibold text-sm">UGX {{ number_format($interestAnalytics['interest_from_active_loans'], 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Pending Interest</span>
                        <span class="text-yellow-600 font-semibold text-sm">UGX {{ number_format($interestAnalytics['pending_interest'], 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm font-semibold">Total Potential Interest</span>
                        <span class="text-purple-600 font-bold text-sm">UGX {{ number_format($interestAnalytics['total_potential_interest'], 0) }}</span>
                    </div>
                </div>
                
                <!-- Collection Rate -->
                <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-700 text-sm font-semibold">Interest Collection Rate</span>
                        <span class="text-gray-800 font-bold text-sm">{{ number_format($interestAnalytics['interest_collection_rate'], 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ min(100, $interestAnalytics['interest_collection_rate']) }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Interest by Loan Type -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Interest by Loan Type</h3>
                <div class="space-y-4">
                    @foreach($interestAnalytics['interest_by_type'] as $type => $data)
                        <div class="p-3 border border-gray-200 rounded-lg">
                            <h4 class="font-semibold text-gray-800 text-sm mb-3">{{ ucfirst(str_replace('_', ' ', $type)) }} Loans</h4>
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <p class="text-gray-600">Total Loans</p>
                                    <p class="font-semibold text-gray-800">{{ $data['total_loans'] }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Interest Earned</p>
                                    <p class="font-semibold text-green-600">UGX {{ number_format($data['interest_earned'], 0) }}</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-gray-600">Potential Interest</p>
                                    <p class="font-semibold text-purple-600">UGX {{ number_format($data['total_interest_potential'], 0) }}</p>
                                </div>
                            </div>
                            @if($data['total_interest_potential'] > 0)
                                <div class="mt-2">
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-600">Collection Rate</span>
                                        <span class="font-semibold">{{ number_format(($data['interest_earned'] / $data['total_interest_potential']) * 100, 1) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ min(100, ($data['interest_earned'] / $data['total_interest_potential']) * 100) }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Monthly Interest Trend -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">Monthly Interest Collection Trend</h3>
                <p class="text-gray-600 text-sm mt-1">Interest earned from completed loans and repayments over the last 12 months</p>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Month</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">Interest from Completed Loans</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-700">Total Repayments</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($interestAnalytics['monthly_trend'] as $month)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ $month['month'] }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-green-600 text-sm">UGX {{ number_format($month['interest_earned'], 0) }}</td>
                                <td class="px-6 py-4 text-right font-semibold text-blue-600 text-sm">UGX {{ number_format($month['repayments'], 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @foreach($interestAnalytics['monthly_trend'] as $month)
                    <div class="p-4 sm:p-6">
                        <div class="mb-3">
                            <p class="text-gray-800 font-semibold text-sm">{{ $month['month'] }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Interest Earned</p>
                                <p class="text-green-600 font-bold text-xs mt-1">UGX {{ number_format($month['interest_earned'], 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Repayments</p>
                                <p class="text-blue-600 font-bold text-xs mt-1">UGX {{ number_format($month['repayments'], 0) }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">Loans by Type</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Loan Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Count</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loansByType as $loan)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loan->count }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600 text-sm">UGX {{ number_format($loan->total_amount, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No loan data available</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($loansByType as $loan)
                    <div class="p-4 sm:p-6">
                        <div class="mb-3">
                            <p class="text-gray-800 font-semibold text-sm">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Count</p>
                                <p class="text-gray-800 font-bold text-sm mt-1">{{ $loan->count }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Amount</p>
                                <p class="text-green-600 font-bold text-sm mt-1">UGX {{ number_format($loan->total_amount, 0) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No loan data available</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Borrowers -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">Top Borrowers</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Loans</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Total Borrowed</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Total Paid</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($memberLoans as $loan)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ $loan->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $loan->loan_count }}</td>
                                <td class="px-6 py-4 font-semibold text-blue-600 text-sm">UGX {{ number_format($loan->total_amount, 0) }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600 text-sm">UGX {{ number_format($loan->total_paid, 0) }}</td>
                                <td class="px-6 py-4 font-semibold text-red-600 text-sm">UGX {{ number_format($loan->total_amount - $loan->total_paid, 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                    <p class="text-sm">No loan data available</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($memberLoans as $loan)
                    <div class="p-4 sm:p-6">
                        <!-- Member Name -->
                        <div class="mb-4">
                            <p class="text-gray-800 font-semibold text-sm">{{ $loan->user->name }}</p>
                            <p class="text-gray-600 text-xs mt-1">Loans: {{ $loan->loan_count }}</p>
                        </div>

                        <!-- Loan Details Grid -->
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Borrowed</p>
                                <p class="text-blue-600 font-bold text-xs mt-1">UGX {{ number_format($loan->total_amount, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Total Paid</p>
                                <p class="text-green-600 font-bold text-xs mt-1">UGX {{ number_format($loan->total_paid, 0) }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-gray-600 text-xs font-semibold">Balance</p>
                                <p class="text-red-600 font-bold text-xs mt-1">UGX {{ number_format($loan->total_amount - $loan->total_paid, 0) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No loan data available</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="px-4 sm:px-6 py-4 border-t border-gray-200">
                {{ $memberLoans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
