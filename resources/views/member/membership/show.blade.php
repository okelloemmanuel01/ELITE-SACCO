@extends('layouts.app')

@section('title', 'Member Registration - Elite SACCO')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Registration Status Card -->
    <div class="md:col-span-1">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Membership Status</h3>
            @if($membership)
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Year</p>
                        <p class="font-semibold text-gray-800">{{ $currentYear }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Registration Fee</p>
                        <p class="font-semibold text-gray-800">UGX {{ number_format($membership->registration_fee, 0) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                            @if($membership->registration_status === 'approved')
                                bg-green-100 text-green-800
                            @elseif($membership->registration_status === 'rejected')
                                bg-red-100 text-red-800
                            @else
                                bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($membership->registration_status) }}
                        </span>
                    </div>
                    @if($membership->approved_at)
                    <div>
                        <p class="text-sm text-gray-600">Approved on</p>
                        <p class="text-gray-800">{{ $membership->approved_at->format('d M Y') }}</p>
                    </div>
                    @endif
                </div>
            @else
                <p class="text-gray-600 mb-4">You haven't submitted your registration fee yet.</p>
            @endif
        </div>
    </div>

    <!-- Registration Form -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Member Registration Fee Payment</h2>

            <form action="{{ route('member.membership.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Registration Year</label>
                    <input type="text" value="{{ $currentYear }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Registration Fee</label>
                    <input type="text" value="UGX 20,000.00" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>

                <div>
                    <label for="payment_details" class="block text-gray-700 font-semibold mb-2">Payment Details</label>
                    <textarea id="payment_details" name="payment_details" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('payment_details') border-red-500 @enderror" placeholder="Enter payment details (e.g., Mpesa confirmation number, bank transfer details, etc.)">{{ old('payment_details') }}</textarea>
                    @error('payment_details')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="payment_proof" class="block text-gray-700 font-semibold mb-2">Payment Proof (PDF, JPG, PNG - Max 5MB)</label>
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

                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                    Submit Registration Fee
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileName = input.files[0]?.name || '';
    document.getElementById('fileName').textContent = fileName;
}
</script>
@endsection
