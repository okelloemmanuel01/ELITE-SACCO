@extends('layouts.app')

@section('title', 'Member Analytics - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6">
        <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4 sm:mb-6 text-xs sm:text-sm">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>

        <!-- Member Info -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 sm:gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-1">{{ $user->email }} | {{ $user->phone }}</p>
                </div>
                <span class="px-3 py-1 rounded-full font-semibold text-xs sm:text-sm w-fit
                    @if($user->status === 'active')
                        bg-green-100 text-green-800
                    @else
                        bg-yellow-100 text-yellow-800
                    @endif">
                    {{ ucfirst($user->status) }}
                </span>
            </div>
        </div>

        <!-- Savings Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4 lg:gap-6">
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Total Savings</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600">UGX {{ number_format($totalSavings, 0) }}</p>
            </div>

            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Total Loans (Approved)</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ $loans->where('status', 'approved')->count() }}</p>
            </div>

            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">Total Borrowed</p>
                <p class="text-2xl sm:text-3xl font-bold text-red-600">UGX {{ number_format($totalLoanAmount, 0) }}</p>
            </div>
        </div>

        <!-- Savings by Year -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800">Savings by Year</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Year</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Total Savings</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Last Updated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($savingsByYear as $saving)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-gray-800">{{ $saving->savings_year }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-green-600">UGX {{ number_format($saving->total, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">-</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 sm:px-6 py-6 sm:py-8 text-center text-gray-500 text-xs sm:text-sm">No savings data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($savingsByYear as $saving)
                    <div class="p-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600 text-xs font-semibold">Year</span>
                            <span class="text-gray-800 text-sm font-semibold">{{ $saving->savings_year }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 text-xs font-semibold">Total Savings</span>
                            <span class="text-green-600 text-sm font-semibold">UGX {{ number_format($saving->total, 0) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-500 text-xs sm:text-sm">No savings data available</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Loans Overview -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow border border-gray-200 overflow-hidden">
            <div class="px-4 sm:px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-base sm:text-lg font-semibold text-gray-800">Loan Details</h3>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Type</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Principal</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Interest</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Total</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Paid</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Balance</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Status</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($loans as $loan)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">{{ $loan->created_at->format('d M Y') }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-gray-800">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">UGX {{ number_format($loan->principal_amount, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">{{ $loan->interest_rate }}%</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-blue-600">UGX {{ number_format($loan->total_amount, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-green-600">UGX {{ number_format($loan->amount_paid, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm font-semibold text-red-600">UGX {{ number_format($loan->balance, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($loan->status === 'active')
                                            bg-green-100 text-green-800
                                        @elseif($loan->status === 'completed')
                                            bg-gray-100 text-gray-800
                                        @elseif($loan->status === 'approved')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                    @if(in_array($loan->status, ['approved', 'active']))
                                        <button onclick="openRepaymentModal({{ $loan->id }}, '{{ $user->name }}', '{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}', {{ $loan->balance }})" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold text-xs transition">
                                            <i class="fas fa-plus mr-1"></i>Repay
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 sm:px-6 py-6 sm:py-8 text-center text-gray-500 text-xs sm:text-sm">No loans available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($loans as $loan)
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-gray-600 text-xs font-semibold">Date</span>
                            <span class="text-gray-800 text-xs font-semibold">{{ $loan->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                            <span class="text-gray-600 text-xs font-semibold">Type</span>
                            <span class="text-gray-800 text-xs font-semibold">{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pb-3 border-b border-gray-200">
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Principal</span>
                                <p class="text-gray-800 text-xs mt-1">UGX {{ number_format($loan->principal_amount, 0) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Interest</span>
                                <p class="text-gray-800 text-xs mt-1">{{ $loan->interest_rate }}%</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pb-3 border-b border-gray-200">
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Total</span>
                                <p class="text-blue-600 text-xs font-semibold mt-1">UGX {{ number_format($loan->total_amount, 0) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Paid</span>
                                <p class="text-green-600 text-xs font-semibold mt-1">UGX {{ number_format($loan->amount_paid, 0) }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 pb-3 border-b border-gray-200">
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Balance</span>
                                <p class="text-red-600 text-xs font-semibold mt-1">UGX {{ number_format($loan->balance, 0) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600 text-xs font-semibold">Status</span>
                                <span class="inline-block mt-1 px-2 py-1 rounded-full text-xs font-semibold
                                    @if($loan->status === 'active')
                                        bg-green-100 text-green-800
                                    @elseif($loan->status === 'completed')
                                        bg-gray-100 text-gray-800
                                    @elseif($loan->status === 'approved')
                                        bg-blue-100 text-blue-800
                                    @else
                                        bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($loan->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            @if(in_array($loan->status, ['approved', 'active']))
                                <button onclick="openRepaymentModal({{ $loan->id }}, '{{ $user->name }}', '{{ ucfirst(str_replace('_', ' ', $loan->loan_type)) }}', {{ $loan->balance }})" class="w-full px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold text-xs transition">
                                    <i class="fas fa-plus mr-1"></i>Add Repayment
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <p class="text-gray-500 text-xs sm:text-sm">No loans available</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Repayment Modal -->
<div id="repaymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 w-full sm:w-96 max-h-screen overflow-y-auto">
        <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Record Loan Repayment</h3>
        <p class="text-xs sm:text-sm text-green-700 bg-green-50 border border-green-200 rounded p-2 mb-4 font-semibold">✓ Auto-approved upon submission</p>
        
        <form id="repaymentForm" method="POST" class="space-y-4">
            @csrf
            
            <div class="bg-blue-50 border border-blue-200 rounded p-3 mb-4">
                <p class="text-xs sm:text-sm text-gray-600">Member: <span id="memberName" class="font-semibold text-gray-800"></span></p>
                <p class="text-xs sm:text-sm text-gray-600 mt-1">Loan: <span id="loanType" class="font-semibold text-gray-800"></span></p>
                <p class="text-xs sm:text-sm text-gray-600 mt-1">Loan Balance: <span id="loanBalance" class="font-semibold text-red-600"></span></p>
                <p class="text-xs sm:text-sm text-gray-600 mt-1">Member's Savings: <span class="font-semibold text-green-600">UGX {{ number_format($totalSavings, 0) }}</span></p>
            </div>

            <div>
                <label for="amount" class="block text-gray-700 font-semibold text-sm mb-2">Repayment Amount *</label>
                <div class="relative">
                    <span class="absolute left-3 top-2.5 text-gray-600 text-sm">UGX</span>
                    <input type="number" id="amount" name="amount" placeholder="0" step="0.01" min="0.01" class="w-full pl-12 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                </div>
            </div>

            <div>
                <label for="payment_method" class="block text-gray-700 font-semibold text-sm mb-2">Payment Method *</label>
                <select id="payment_method" name="payment_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                    <option value="">Select payment method</option>
                    <option value="mobile_money">Mobile Money</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="cash">Cash</option>
                    <option value="savings_deduction">Pay from Member's Savings</option>
                </select>
            </div>

            <div class="flex gap-2 flex-col sm:flex-row pt-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition text-sm">
                    <i class="fas fa-check mr-1"></i>Record Repayment
                </button>
                <button type="button" onclick="closeRepaymentModal()" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg transition text-sm">
                    <i class="fas fa-times mr-1"></i>Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRepaymentModal(loanId, memberName, loanType, balance) {
    document.getElementById('memberName').textContent = memberName;
    document.getElementById('loanType').textContent = loanType;
    document.getElementById('loanBalance').textContent = 'UGX ' + new Intl.NumberFormat('en-US').format(balance);
    
    const form = document.getElementById('repaymentForm');
    form.action = `/admin/loans/${loanId}/record-repayment`;
    
    document.getElementById('repaymentModal').classList.remove('hidden');
    document.getElementById('amount').focus();
}

function closeRepaymentModal() {
    document.getElementById('repaymentModal').classList.add('hidden');
    document.getElementById('repaymentForm').reset();
}

// Close modal when clicking outside
document.getElementById('repaymentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRepaymentModal();
    }
});
</script>

@endsection
