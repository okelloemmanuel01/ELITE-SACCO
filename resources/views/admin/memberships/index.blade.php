@extends('layouts.app')

@section('title', 'Approve Memberships - Elite SACCO')

@section('content')
<div class="space-y-4 sm:space-y-6">
    <h2 class="text-xl sm:text-2xl font-bold text-gray-800">Member Registrations</h2>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 sm:px-6 py-3 sm:py-4 bg-gray-100 border-b">
            <p class="text-gray-800 font-semibold text-sm sm:text-base">Total: {{ $memberships->total() }} registrations</p>
        </div>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Member Name</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Email</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Year</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Fee</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Status</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Date</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-gray-700 font-semibold text-sm">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($memberships as $membership)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 sm:px-6 py-3 font-semibold text-gray-800 text-sm">
                                {{ $membership->user ? $membership->user->name : 'Deleted User' }}
                                @if($membership->user && $membership->user->trashed())
                                    <span class="text-xs text-red-500 ml-2">(Deleted)</span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-gray-600 text-sm">
                                {{ $membership->user ? $membership->user->email : 'N/A' }}
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-sm">{{ $membership->membership_year }}</td>
                            <td class="px-4 sm:px-6 py-3 font-semibold text-sm">UGX {{ number_format($membership->registration_fee, 0) }}</td>
                            <td class="px-4 sm:px-6 py-3">
                                <span class="px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold
                                    @if($membership->registration_status === 'approved')
                                        bg-green-100 text-green-800
                                    @elseif($membership->registration_status === 'rejected')
                                        bg-red-100 text-red-800
                                    @else
                                        bg-yellow-100 text-yellow-800
                                    @endif">
                                    {{ ucfirst($membership->registration_status) }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 py-3 text-gray-600 text-sm">{{ $membership->created_at->format('d M Y') }}</td>
                            <td class="px-4 sm:px-6 py-3 text-sm">
                                @if($membership->registration_status === 'pending' && $membership->user)
                                    <div class="flex gap-2">
                                        <button onclick="showDetailsModal({{ $membership->id }}, '{{ $membership->user->name }}', '{{ $membership->payment_details }}', '{{ asset($membership->payment_proof) }}')" class="text-blue-600 hover:text-blue-800 font-semibold">View</button>
                                        <form action="{{ route('admin.memberships.approve', $membership) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-green-600 hover:text-green-800 font-semibold">✓</button>
                                        </form>
                                        <button onclick="showRejectModal({{ $membership->id }})" class="text-red-600 hover:text-red-800 font-semibold">✕</button>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-sm">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2 block text-gray-300"></i>
                                No membership registrations to approve
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden">
            @forelse($memberships as $membership)
                <div class="border-b p-4 space-y-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $membership->user ? $membership->user->name : 'Deleted User' }}
                                @if($membership->user && $membership->user->trashed())
                                    <span class="text-xs text-red-500 ml-2">(Deleted)</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-600">{{ $membership->user ? $membership->user->email : 'N/A' }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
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
                    <div class="grid grid-cols-3 gap-2 text-sm">
                        <div>
                            <p class="text-gray-600 text-xs">Year</p>
                            <p class="font-semibold">{{ $membership->membership_year }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-xs">Fee</p>
                            <p class="font-semibold">UGX {{ number_format($membership->registration_fee, 0) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-xs">Date</p>
                            <p class="font-semibold text-xs">{{ $membership->created_at->format('d M') }}</p>
                        </div>
                    </div>
                    @if($membership->registration_status === 'pending' && $membership->user)
                        <div class="flex gap-2 pt-2">
                            <button onclick="showDetailsModal({{ $membership->id }}, '{{ $membership->user->name }}', '{{ $membership->payment_details }}', '{{ asset($membership->payment_proof) }}')" class="flex-1 text-blue-600 hover:bg-blue-50 border border-blue-200 rounded py-2 text-sm font-semibold">View Details</button>
                            <form action="{{ route('admin.memberships.approve', $membership) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full text-green-600 hover:bg-green-50 border border-green-200 rounded py-2 text-sm font-semibold">Approve</button>
                            </form>
                            <button onclick="showRejectModal({{ $membership->id }})" class="flex-1 text-red-600 hover:bg-red-50 border border-red-200 rounded py-2 text-sm font-semibold">Reject</button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-2 block text-gray-300"></i>
                    <p class="text-sm">No registrations to approve</p>
                </div>
            @endforelse
        </div>
    </div>

    {{ $memberships->links() }}
</div>

<!-- Details Modal -->
<div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
    <div class="bg-white rounded-lg shadow w-full max-w-2xl m-4">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800">Member Registration Details</h3>
        </div>
        
        <div class="p-6 space-y-6">
            <div>
                <p class="text-sm text-gray-600 mb-2">Member Name</p>
                <p class="text-lg font-semibold text-gray-800" id="detailMemberName"></p>
            </div>
            
            <div>
                <p class="text-sm text-gray-600 mb-2">Payment Details</p>
                <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50" id="detailPaymentDetails" readonly rows="3"></textarea>
            </div>
            
            <div>
                <p class="text-sm text-gray-600 mb-2">Payment Proof</p>
                <div class="border border-gray-300 rounded-lg overflow-hidden bg-gray-50">
                    <img id="detailPaymentProof" src="" alt="Payment Proof" class="w-full h-auto max-h-96 object-cover">
                </div>
            </div>
        </div>
        
        <div class="px-6 py-4 border-t bg-gray-50 flex justify-end">
            <button type="button" onclick="hideDetailsModal()" class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition">Close</button>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow p-6 w-96">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Reject Registration</h3>
        <form id="rejectForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="reason" class="block text-gray-700 font-semibold mb-2">Reason for Rejection</label>
                <textarea id="reason" name="reason" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required></textarea>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-lg transition">Reject</button>
                <button type="button" onclick="hideRejectModal()" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg transition">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function showDetailsModal(membershipId, memberName, paymentDetails, paymentProof) {
    document.getElementById('detailMemberName').textContent = memberName;
    document.getElementById('detailPaymentDetails').value = paymentDetails;
    document.getElementById('detailPaymentProof').src = paymentProof;
    document.getElementById('detailsModal').classList.remove('hidden');
}

function hideDetailsModal() {
    document.getElementById('detailsModal').classList.add('hidden');
}

function showRejectModal(membershipId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/memberships/${membershipId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
}
</script>
@endsection
