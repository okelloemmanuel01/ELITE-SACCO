@extends('layouts.app')

@section('title', 'Approve Savings - Elite SACCO')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2">Pending Savings Approvals</h2>
            <p class="text-gray-600 text-sm sm:text-base">Total Pending: <span class="font-semibold">{{ $savings->total() }}</span></p>
        </div>

        <!-- Table/Cards Container -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Week</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Method</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Proof</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($savings as $saving)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-semibold text-gray-800 text-sm">{{ $saving->user->name }}</td>
                                <td class="px-6 py-4 font-semibold text-green-600 text-sm">UGX {{ number_format($saving->amount, 0) }}</td>
                                <td class="px-6 py-4 text-gray-700 text-sm">Week {{ $saving->week_number }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if($saving->payment_proof)
                                        <a href="{{ asset($saving->payment_proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold">View</a>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $saving->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 space-x-2 text-sm">
                                    <form action="{{ route('admin.savings.approve', $saving) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-600 hover:text-green-800 font-semibold">Approve</button>
                                    </form>
                                    <span class="text-gray-400">|</span>
                                    <button onclick="showRejectModal({{ $saving->id }})" class="text-red-600 hover:text-red-800 font-semibold">Reject</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="text-gray-400">
                                        <i class="fas fa-inbox text-4xl mb-2 block text-gray-300"></i>
                                        <p>No savings pending approval</p>
                                    </div>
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
                        <!-- Header: Member Name -->
                        <div class="mb-4">
                            <p class="text-gray-800 font-semibold text-sm sm:text-base">{{ $saving->user->name }}</p>
                            <p class="text-gray-600 text-xs mt-1">Week {{ $saving->week_number }} • {{ $saving->created_at->format('d M Y') }}</p>
                        </div>

                        <!-- Details Grid -->
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Amount</p>
                                <p class="text-green-600 font-bold text-sm mt-1">UGX {{ number_format($saving->amount, 0) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Method</p>
                                <p class="text-gray-800 text-xs mt-1">{{ ucfirst(str_replace('_', ' ', $saving->payment_method)) }}</p>
                            </div>
                        </div>

                        <!-- Proof -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            <p class="text-gray-600 text-xs font-semibold">Payment Proof</p>
                            @if($saving->payment_proof)
                                <a href="{{ asset($saving->payment_proof) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold text-xs mt-1 inline-flex items-center gap-1">
                                    <i class="fas fa-image"></i> View
                                </a>
                            @else
                                <p class="text-gray-400 text-xs mt-1">—</p>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <form action="{{ route('admin.savings.approve', $saving) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full px-3 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold text-xs sm:text-sm rounded-lg transition">
                                    <i class="fas fa-check mr-1"></i>Approve
                                </button>
                            </form>
                            <button onclick="showRejectModal({{ $saving->id }})" class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs sm:text-sm rounded-lg transition">
                                <i class="fas fa-times mr-1"></i>Reject
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">No savings pending approval</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $savings->links() }}
        </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow p-6 w-full sm:w-96">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reject Saving</h3>
        <form id="rejectForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="reason" class="block text-gray-700 font-semibold mb-2 text-sm">Reason for Rejection</label>
                <textarea id="reason" name="reason" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-600 focus:border-transparent" required></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition text-sm">Reject</button>
                <button type="button" onclick="hideRejectModal()" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg transition text-sm">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectModal(savingId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/savings/${savingId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}
</script>
@endsection
