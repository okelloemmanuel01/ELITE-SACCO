@extends('layouts.app')

@section('title', 'Apply for Loan - Elite SACCO')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Apply for Loan</h2>

        <form action="{{ route('member.loans.store') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Loan Type Selection -->
            <div class="space-y-4">
                <label class="block text-gray-700 font-semibold mb-4">Loan Type *</label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- 2-Week Loan -->
                    <div class="relative">
                        <input type="radio" id="two_week" name="loan_type" value="two_week" class="hidden peer" required checked>
                        <label for="two_week" class="cursor-pointer border-2 border-gray-300 rounded-lg p-6 block peer-checked:border-green-600 peer-checked:bg-green-50 transition">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">2-Week Loan</h3>
                            <p class="text-2xl font-bold text-green-600 mb-2">10% Interest</p>
                            <p class="text-sm text-gray-600 mb-2">Interest calculated on 10% for 14 days</p>
                            <p class="text-xs text-gray-500">Daily interest: ~0.71% per day</p>
                        </label>
                    </div>

                    <!-- Monthly Loan -->
                    <div class="relative">
                        <input type="radio" id="monthly" name="loan_type" value="monthly" class="hidden peer" required>
                        <label for="monthly" class="cursor-pointer border-2 border-gray-300 rounded-lg p-6 block peer-checked:border-green-600 peer-checked:bg-green-50 transition">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">Monthly Loan</h3>
                            <p class="text-2xl font-bold text-green-600 mb-2">15% Interest</p>
                            <p class="text-sm text-gray-600 mb-2">Interest calculated on 15% for 30 days</p>
                            <p class="text-xs text-gray-500">Daily interest: ~0.5% per day</p>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Principal Amount -->
            <div>
                <label for="principal_amount" class="block text-gray-700 font-semibold mb-2">Principal Amount (UGX) *</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-gray-600">UGX</span>
                    <input type="number" id="principal_amount" name="principal_amount" step="100" min="100" max="1000000" value="{{ old('principal_amount') }}" class="w-full pl-12 pr-4 py-2 border border-gray-300 rounded-lg @error('principal_amount') border-red-500 @enderror" placeholder="0.00" required>
                </div>
                @error('principal_amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Interest Calculation Preview -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <h3 class="font-semibold text-gray-800 mb-4">Loan Breakdown</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Principal Amount</span>
                        <span class="font-semibold text-gray-800" id="preview_principal">UGX 0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Interest (<span id="preview_rate">10</span>%)</span>
                        <span class="font-semibold text-gray-800" id="preview_interest">UGX 0.00</span>
                    </div>
                    <div class="border-t border-gray-300 my-3 pt-3 flex justify-between">
                        <span class="font-semibold text-gray-800">Total Amount Due</span>
                        <span class="font-semibold text-green-600 text-lg" id="preview_total">UGX 0.00</span>
                    </div>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800 leading-relaxed">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Important:</strong> By applying for this loan, you agree that:
                </p>
                <ul class="text-sm text-blue-800 mt-2 ml-6 list-disc space-y-1">
                    <li>Interest is calculated daily and added to your loan balance</li>
                    <li>You must repay the full amount by the due date</li>
                    <li>Late repayment may result in additional penalties</li>
                    <li>Your loan application requires admin approval</li>
                </ul>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                    Apply for Loan
                </button>
                <a href="{{ route('member.loans.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-lg transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const principalInput = document.getElementById('principal_amount');
const loanTypeInputs = document.querySelectorAll('input[name="loan_type"]');

function updatePreview() {
    const principal = parseFloat(principalInput.value) || 0;
    const loanType = document.querySelector('input[name="loan_type"]:checked').value;
    const rate = loanType === 'two_week' ? 10 : 15;

    const interest = principal * rate / 100;
    const total = principal + interest;

    document.getElementById('preview_principal').textContent = 'UGX ' + principal.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('preview_interest').textContent = 'UGX ' + interest.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('preview_total').textContent = 'UGX ' + total.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('preview_rate').textContent = rate;
}

principalInput.addEventListener('input', updatePreview);
loanTypeInputs.forEach(input => input.addEventListener('change', updatePreview));
updatePreview();
</script>
@endsection
