@extends('layouts.app')

@section('title', 'Pending Loan Repayments - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-4 sm:space-y-6">
        <div class="mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Pending Loan Repayments</h2>
            <p class="text-gray-600 text-sm sm:text-base">Total Pending: <span class="font-semibold">{{ $repayments->total() }}</span></p>
        </div>

        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-0 border border-gray-200 overflow-hidden">
            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Member</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Loan</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Repayment</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Method</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Proof</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Date</th>
                            <th class="px-4 sm:px-6 py-3 sm:py-4 text-left text-xs sm:text-sm font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($repayments as $repayment)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 sm:px-6 py-3 sm:py-4 font-semibold text-xs sm:text-sm text-gray-800">{{ $repayment->user->name }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">
                                    <div class="font-semibold text-gray-800">{{ ucfirst($repayment->loan->loan_type) }}</div>
                                    <div class="text-gray-600">UGX {{ number_format($repayment->loan->principal_amount, 0) }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 font-semibold text-xs sm:text-sm text-green-600">UGX {{ number_format($repayment->amount, 0) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                    @if($repayment->payment_proof)
                                        <a href="{{ asset($repayment->payment_proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold">View</a>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-600">{{ $repayment->created_at->format('d M Y') }}</td>
                                <td class="px-4 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <form action="{{ route('admin.loans.approve-repayment', $repayment) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-green-600 hover:text-green-800 font-semibold text-xs">Approve</button>
                                        </form>
                                        <span class="text-gray-400">|</span>
                                        <button onclick="showRejectModal({{ $repayment->id }})" class="text-red-600 hover:text-red-800 font-semibold text-xs">Reject</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 sm:px-6 py-8 sm:py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-inbox text-3xl sm:text-4xl mb-3 block text-gray-300"></i>
                                        <p class="text-xs sm:text-sm">No repayments pending approval</p>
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
                    <div class="p-4 sm:p-6 space-y-4">
                        <!-- Member & Loan Info -->
                        <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Member</p>
                                <p class="text-gray-800 text-xs sm:text-sm font-semibold mt-1">{{ $repayment->user->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-600 text-xs font-semibold">Loan</p>
                                <p class="text-gray-800 text-xs sm:text-sm font-semibold mt-1">{{ ucfirst($repayment->loan->loan_type) }}</p>
                                <p class="text-gray-600 text-xs mt-0.5">UGX {{ number_format($repayment->loan->principal_amount, 0) }}</p>
                            </div>
                        </div>

                        <!-- Repayment Amount -->
                        <div class="pb-3 border-b border-gray-200">
                            <p class="text-gray-600 text-xs font-semibold">Repayment Amount</p>
                            <p class="text-green-600 text-xs sm:text-sm font-semibold mt-1">UGX {{ number_format($repayment->amount, 0) }}</p>
                        </div>

                        <!-- Method & Proof -->
                        <div class="grid grid-cols-2 gap-4 pb-3 border-b border-gray-200">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Method</p>
                                <p class="text-gray-800 text-xs mt-1">{{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Proof</p>
                                @if($repayment->payment_proof)
                                    <a href="{{ asset($repayment->payment_proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold text-xs mt-1 inline-block">View</a>
                                @else
                                    <span class="text-gray-400 text-xs mt-1">—</span>
                                @endif
                            </div>
                        </div>

                        <!-- Date & Actions -->
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $repayment->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('admin.loans.approve-repayment', $repayment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white font-semibold text-xs rounded transition">
                                        <i class="fas fa-check mr-1"></i>Approve
                                    </button>
                                </form>
                                <button onclick="showRejectModal({{ $repayment->id }})" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs rounded transition">
                                    <i class="fas fa-times mr-1"></i>Reject
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-3 block text-gray-300"></i>
                        <p class="text-gray-500 text-sm">No repayments pending approval</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $repayments->links() }}
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg sm:rounded-xl shadow-lg p-4 sm:p-6 w-full sm:w-96">
        <h3 class="text-lg sm:text-xl font-semibold text-gray-800 mb-4">Reject Repayment</h3>
        <form id="rejectForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="reason" class="block text-gray-700 font-semibold text-sm mb-2">Reason for Rejection</label>
                <textarea id="reason" name="reason" rows="4" class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg text-sm" required></textarea>
            </div>
            <div class="flex gap-2 flex-col sm:flex-row">
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition text-sm">Reject</button>
                <button type="button" onclick="hideRejectModal()" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg transition text-sm">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(repaymentId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/loans/repayments/${repaymentId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
}
</script>
@endsection
