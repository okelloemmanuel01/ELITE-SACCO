@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-4 sm:py-6">
    <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-8">
        <div class="mb-4 sm:mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Referral Withdrawals</h1>
            <p class="text-sm sm:text-base text-gray-600">Manage referral bonus withdrawal requests</p>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-3 sm:px-6 py-3 sm:py-4 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <h2 class="text-base sm:text-lg font-semibold text-gray-900">Withdrawal Requests</h2>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.referrals.withdrawals', ['status' => 'pending']) }}" 
                           class="px-2 sm:px-3 py-1 text-xs sm:text-sm bg-yellow-100 text-yellow-800 rounded-full">
                            Pending
                        </a>
                        <a href="{{ route('admin.referrals.withdrawals', ['status' => 'approved']) }}" 
                           class="px-2 sm:px-3 py-1 text-xs sm:text-sm bg-green-100 text-green-800 rounded-full">
                            Approved
                        </a>
                        <a href="{{ route('admin.referrals.withdrawals', ['status' => 'rejected']) }}" 
                           class="px-2 sm:px-3 py-1 text-xs sm:text-sm bg-red-100 text-red-800 rounded-full">
                            Rejected
                        </a>
                    </div>
                </div>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mobile Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($withdrawals as $withdrawal)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $withdrawal->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $withdrawal->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($withdrawal->amount) }} UGX
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $withdrawal->mobile_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($withdrawal->status === 'pending')
                                        <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">
                                            Pending
                                        </span>
                                    @elseif($withdrawal->status === 'approved')
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">
                                            Approved
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $withdrawal->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($withdrawal->status === 'pending')
                                        <form method="POST" action="{{ route('admin.referrals.approve-withdrawal', $withdrawal) }}" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-green-600 hover:text-green-900 mr-3">
                                                Approve
                                            </button>
                                        </form>
                                        <button onclick="showRejectModal({{ $withdrawal->id }})" class="text-red-600 hover:text-red-900">
                                            Reject
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No withdrawal requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($withdrawals as $withdrawal)
                    <div class="p-3 sm:p-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $withdrawal->user->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $withdrawal->user->email }}</p>
                            </div>
                            @if($withdrawal->status === 'pending')
                                <span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full ml-2">
                                    Pending
                                </span>
                            @elseif($withdrawal->status === 'approved')
                                <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full ml-2">
                                    Approved
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full ml-2">
                                    Rejected
                                </span>
                            @endif
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <p class="text-xs text-gray-500">Amount</p>
                                <p class="text-sm font-medium text-gray-900">{{ number_format($withdrawal->amount) }} UGX</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Mobile</p>
                                <p class="text-sm text-gray-900">{{ $withdrawal->mobile_number }}</p>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <p class="text-xs text-gray-500">Date</p>
                            <p class="text-sm text-gray-900">{{ $withdrawal->created_at->format('M d, Y') }}</p>
                        </div>
                        
                        @if($withdrawal->status === 'pending')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.referrals.approve-withdrawal', $withdrawal) }}" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-full px-3 py-2 bg-green-600 text-white text-xs font-medium rounded">
                                        Approve
                                    </button>
                                </form>
                                <button onclick="showRejectModal({{ $withdrawal->id }})" class="flex-1 px-3 py-2 bg-red-600 text-white text-xs font-medium rounded">
                                    Reject
                                </button>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-500">
                        <p class="text-sm">No withdrawal requests found.</p>
                    </div>
                @endforelse
            </div>

            <div class="px-3 sm:px-6 py-3 sm:py-4 border-t border-gray-200">
                {{ $withdrawals->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg p-4 sm:p-6 w-full max-w-md">
            <h3 class="text-base sm:text-lg font-semibold mb-4">Reject Withdrawal</h3>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason for rejection</label>
                    <textarea name="reason" required class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm" rows="3"></textarea>
                </div>
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="button" onclick="hideRejectModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md text-sm">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal(withdrawalId) {
    document.getElementById('rejectForm').action = `/admin/referrals/withdrawal/${withdrawalId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection