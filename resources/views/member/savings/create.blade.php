@extends('layouts.app')

@section('title', 'New Saving - Elite SACCO')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Record New Saving</h2>

        <form action="{{ route('member.savings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="week_number" class="block text-gray-700 font-semibold mb-2">Week Number *</label>
                <input type="number" id="week_number" name="week_number" min="1" max="52" value="{{ old('week_number', $currentWeek) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('week_number') border-red-500 @enderror" required>
                @error('week_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-sm text-gray-500 mt-1">Enter the week number (1-52)</p>
            </div>

            <div>
                <label for="amount" class="block text-gray-700 font-semibold mb-2">Amount (UGX) *</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('amount') border-red-500 @enderror" required>
                @error('amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="payment_method" class="block text-gray-700 font-semibold mb-2">Payment Method *</label>
                <select id="payment_method" name="payment_method" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('payment_method') border-red-500 @enderror" required>
                    <option value="">Select payment method</option>
                    <option value="mobile_money">Mobile Money (M-Pesa)</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
                @error('payment_method')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="payment_proof" class="block text-gray-700 font-semibold mb-2">Payment Proof (PDF, JPG, PNG - Max 5MB) *</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-green-500 transition">
                    <input type="file" id="payment_proof" name="payment_proof" class="hidden" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName(this)">
                    <label for="payment_proof" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                        <p class="text-gray-600">Click to upload or drag and drop</p>
                        <p class="text-sm text-gray-500">PDF, JPG, PNG (Max 5MB)</p>
                        <p class="text-sm font-semibold text-gray-700 mt-2" id="fileName"></p>
                    </label>
                </div>
                @error('payment_proof')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Your saving will be submitted for admin approval. Once approved, it will be added to your total savings.
                </p>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                    Submit Saving
                </button>
                <a href="{{ route('member.savings.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 rounded-lg transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileName = input.files[0]?.name || '';
    document.getElementById('fileName').textContent = fileName;
}
</script>
@endsection
