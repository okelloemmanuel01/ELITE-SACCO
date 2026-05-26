@extends('layouts.app')

@section('title', 'Loan Details - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <a href="{{ route('member.loans.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-6 sm:mb-8 text-sm sm:text-base">
            <i class="fas fa-arrow-left"></i> Back to Loans
        </a>

        <!-- Loan Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Loan Type</p>
                <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</p>
                <p class="text-xs text-gray-500 mt-2">{{ $loan->interest_rate }}% interest</p>
            </div>

            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Total Amount</p>
                <p class="text-xl sm:text-2xl font-bold text-green-600">UGX {{ number_format($loan->total_amount, 0) }}</p>
                <p class="text-xs text-gray-500 mt-2">Principal: UGX {{ number_format($loan->principal_amount, 0) }}</p>
            </div>

            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Status</p>
                <span class="inline-block px-3 py-1 rounded-full font-semibold text-sm sm:text-base
                    @if($loan->status === 'active')
                        bg-green-100 text-green-800
                    @elseif($loan->status === 'approved')
                        bg-blue-100 text-blue-800
                    @elseif($loan->status === 'completed')
                        bg-gray-100 text-gray-800
                    @else
                        bg-yellow-100 text-yellow-800
                    @endif">
                    {{ ucfirst($loan->status) }}
                </span>
            </div>
        </div>

        <!-- Loan Details -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
            <!-- Left Column -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Loan Details</h3>
                <div class="space-y-4">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Principal Amount</span>
                        <span class="font-semibold text-gray-800 text-xs sm:text-sm">UGX {{ number_format($loan->principal_amount, 0) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Interest Rate</span>
                        <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $loan->interest_rate }}%</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Interest Amount</span>
                        <span class="font-semibold text-gray-800 text-xs sm:text-sm">UGX {{ number_format($loan->interest_amount, 0) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Total Amount Due</span>
                        <span class="font-semibold text-green-600 text-sm sm:text-base">UGX {{ number_format($loan->total_amount, 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Payment Progress</h3>
                <div class="space-y-4">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Amount Paid</span>
                        <span class="font-semibold text-green-600 text-xs sm:text-sm">UGX {{ number_format($loan->amount_paid, 0) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Remaining Balance</span>
                        <span class="font-semibold text-red-600 text-xs sm:text-sm">UGX {{ number_format($loan->balance, 0) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600 text-xs sm:text-sm">Start Date</span>
                        <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $loan->start_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 text-xs sm:text-sm">Due Date</span>
                        <span class="font-semibold text-gray-800 text-xs sm:text-sm">{{ $loan->due_date->format('d M Y') }}</span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs sm:text-sm font-semibold text-gray-700">Payment Progress</span>
                        <span class="text-xs sm:text-sm font-semibold text-gray-700">{{ round(($loan->amount_paid / $loan->total_amount) * 100) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-600 h-3 rounded-full transition-all" style="width: {{ ($loan->amount_paid / $loan->total_amount) * 100 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Interest Logs -->
        @if($interestLogs->count() > 0)
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200 mb-6 sm:mb-8">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Interest Logs (Last 30 Days)</h3>
                
                <!-- Desktop View -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Date</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-right text-xs sm:text-sm font-semibold text-gray-700">Daily Interest</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-right text-xs sm:text-sm font-semibold text-gray-700">Cumulative Interest</th>
                                <th class="px-4 sm:px-6 py-3 sm:py-4 text-right text-xs sm:text-sm font-semibold text-gray-700">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($interestLogs as $log)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">{{ $log->date->format('d M Y') }}</td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-right font-semibold text-xs sm:text-sm">UGX {{ number_format($log->daily_interest, 0) }}</td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-right font-semibold text-xs sm:text-sm">UGX {{ number_format($log->cumulative_interest, 0) }}</td>
                                    <td class="px-4 sm:px-6 py-3 sm:py-4 text-right font-semibold text-red-600 text-xs sm:text-sm">UGX {{ number_format($log->balance, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="md:hidden space-y-3">
                    @foreach($interestLogs as $log)
                        <div class="p-4 border border-gray-200 rounded-lg">
                            <div class="flex justify-between mb-2">
                                <span class="text-xs font-semibold text-gray-600">Date</span>
                                <span class="text-xs font-semibold text-gray-800">{{ $log->date->format('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="text-xs font-semibold text-gray-600">Daily Interest</span>
                                <span class="text-xs font-semibold text-gray-800">UGX {{ number_format($log->daily_interest, 0) }}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="text-xs font-semibold text-gray-600">Cumulative Interest</span>
                                <span class="text-xs font-semibold text-gray-800">UGX {{ number_format($log->cumulative_interest, 0) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-xs font-semibold text-gray-600">Balance</span>
                                <span class="text-xs font-semibold text-red-600">UGX {{ number_format($log->balance, 0) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Repayments -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200 mb-6 sm:mb-8">
            <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4 sm:mb-6">Repayments</h3>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Amount</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Method</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($repayments as $repayment)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">{{ $repayment->created_at->format('d M Y') }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 font-semibold text-xs sm:text-sm">UGX {{ number_format($repayment->amount, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($repayment->status === 'approved')
                                            bg-green-100 text-green-800
                                        @elseif($repayment->status === 'rejected')
                                            bg-red-100 text-red-800
                                        @else
                                            bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($repayment->status) }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">{{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 sm:px-6 py-6 sm:py-8 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-inbox text-3xl sm:text-4xl mb-3 block opacity-50"></i>
                                        <p class="text-xs sm:text-sm">No repayments yet</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($repayments as $repayment)
                    <div class="py-4 px-0">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $repayment->created_at->format('d M Y') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($repayment->status === 'approved')
                                    bg-green-100 text-green-800
                                @elseif($repayment->status === 'rejected')
                                    bg-red-100 text-red-800
                                @else
                                    bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($repayment->status) }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-3">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Amount</p>
                                <p class="text-gray-800 font-semibold text-xs mt-1">UGX {{ number_format($repayment->amount, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Method</p>
                                <p class="text-gray-800 text-xs mt-1">{{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <i class="fas fa-inbox text-3xl mb-3 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No repayments yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
