@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-black py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold text-gray-100 mb-2">Referral Details</h1>
                <p class="text-gray-400">View and manage referral information</p>
            </div>
            <a href="{{ route('admin.referrals.index') }}" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-gray-300 font-bold rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Details -->
            <div class="lg:col-span-2">
                <!-- Referrer Card -->
                <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-100 mb-6 flex items-center gap-2">
                        <i class="fas fa-user-tie text-green-500"></i> Referrer
                    </h2>
                    
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-16 h-16 rounded-full bg-green-500/20 border-2 border-green-500 flex items-center justify-center">
                            <i class="fas fa-user text-green-400 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-100">{{ $referral->referrer->name }}</p>
                            <p class="text-gray-400">{{ $referral->referrer->email }}</p>
                            <p class="text-gray-500 text-sm">{{ $referral->referrer->phone }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-6 border-t border-gray-700">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">Status</p>
                            <p class="text-gray-100 font-semibold">
                                @if($referral->referrer->status === 'active')
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/50">
                                        <i class="fas fa-check-circle"></i> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-gray-500/20 text-gray-400 border border-gray-500/50">
                                        Inactive
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm mb-1">Total Referrals</p>
                            <p class="text-gray-100 font-semibold text-lg">{{ $referral->referrer->referrals()->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Referee Card -->
                <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-100 mb-6 flex items-center gap-2">
                        <i class="fas fa-user text-blue-500"></i> Referred User
                    </h2>
                    
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-16 h-16 rounded-full bg-blue-500/20 border-2 border-blue-500 flex items-center justify-center">
                            <i class="fas fa-user text-blue-400 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-gray-100">{{ $referral->referee->name }}</p>
                            <p class="text-gray-400">{{ $referral->referee->email }}</p>
                            <p class="text-gray-500 text-sm">{{ $referral->referee->phone }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-6 border-t border-gray-700">
                        <div>
                            <p class="text-gray-500 text-sm mb-1">Status</p>
                            <p class="text-gray-100 font-semibold">
                                @if($referral->referee->status === 'active')
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/50">
                                        <i class="fas fa-check-circle"></i> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400 border border-yellow-500/50">
                                        Pending
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm mb-1">Membership</p>
                            <p class="text-gray-100 font-semibold">{{ $referral->referee->memberships()->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Referral Information -->
                <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 p-8">
                    <h2 class="text-2xl font-bold text-gray-100 mb-6 flex items-center gap-2">
                        <i class="fas fa-link text-purple-500"></i> Referral Information
                    </h2>
                    
                    <div class="space-y-6">
                        <div>
                            <p class="text-gray-500 text-sm mb-2">Referral Code</p>
                            <div class="flex items-center gap-3">
                                <input type="text" readonly value="{{ $referral->code }}" 
                                    class="flex-1 px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-gray-100 font-mono text-lg"
                                    id="refCode">
                                <button onclick="copyToClipboard('{{ $referral->code }}')" class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm mb-2">Referral Status</p>
                            <div class="flex items-center gap-3">
                                @if($referral->status === 'approved')
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-green-500/20 text-green-400 border border-green-500/50">
                                        <i class="fas fa-check-circle"></i> Approved
                                    </span>
                                @elseif($referral->status === 'pending')
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-blue-500/20 text-blue-400 border border-blue-500/50">
                                        <i class="fas fa-hourglass"></i> Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold bg-red-500/20 text-red-400 border border-red-500/50">
                                        <i class="fas fa-times-circle"></i> Rejected
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm mb-2">Date Created</p>
                            <p class="text-gray-100 text-lg">{{ $referral->created_at->format('F d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Bonus & Actions -->
            <div>
                <!-- Bonus Card -->
                @if($referral->bonus)
                    <div class="bg-gradient-to-br from-yellow-500/20 to-yellow-600/20 rounded-2xl shadow-2xl border border-yellow-500/50 p-6 mb-6">
                        <h3 class="text-xl font-bold text-yellow-100 mb-4 flex items-center gap-2">
                            <i class="fas fa-gift"></i> Bonus
                        </h3>
                        
                        <div class="bg-gray-800/50 rounded-lg p-4 mb-4">
                            <p class="text-yellow-400 text-3xl font-bold">{{ number_format($referral->bonus->amount) }}</p>
                            <p class="text-yellow-300 text-sm">UGX</p>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <p class="text-yellow-200 text-sm mb-1">Status</p>
                                @if($referral->bonus->isAwarded())
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-500/30 text-green-300 border border-green-500/50">
                                        <i class="fas fa-check-circle"></i> Awarded
                                    </span>
                                @elseif($referral->bonus->status === 'pending')
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500/30 text-yellow-300 border border-yellow-500/50">
                                        <i class="fas fa-hourglass"></i> Pending
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-500/30 text-red-300 border border-red-500/50">
                                        <i class="fas fa-times-circle"></i> Cancelled
                                    </span>
                                @endif
                            </div>
                            @if($referral->bonus->awarded_at)
                                <div>
                                    <p class="text-yellow-200 text-sm mb-1">Awarded Date</p>
                                    <p class="text-yellow-100">{{ $referral->bonus->awarded_at->format('M d, Y') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="bg-gray-700/50 rounded-2xl shadow-2xl border border-gray-600 p-6 mb-6">
                        <p class="text-gray-400 text-center">No bonus record yet</p>
                    </div>
                @endif

                <!-- Actions Card -->
                <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 p-6">
                    <h3 class="text-xl font-bold text-gray-100 mb-4">Actions</h3>
                    
                    <div class="space-y-3">
                        @if($referral->status === 'pending')
                            <form action="{{ route('admin.referrals.approve', $referral) }}" method="POST" class="block">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg transition flex items-center justify-center gap-2" onclick="return confirm('Approve this referral?')">
                                    <i class="fas fa-check-circle"></i> Approve Referral
                                </button>
                            </form>

                            <button onclick="showRejectModal()" class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition flex items-center justify-center gap-2">
                                <i class="fas fa-times-circle"></i> Reject Referral
                            </button>
                        @endif

                        @if($referral->bonus && $referral->bonus->status === 'pending')
                            <form action="{{ route('admin.referrals.award-bonus', $referral->bonus) }}" method="POST" class="block pt-3 border-t border-gray-700">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="w-full px-4 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-bold rounded-lg transition flex items-center justify-center gap-2" onclick="return confirm('Award this bonus?')">
                                    <i class="fas fa-award"></i> Award Bonus
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.referrals.index') }}" class="block w-full px-4 py-3 bg-gray-700 hover:bg-gray-600 text-gray-300 font-bold rounded-lg transition text-center">
                            Back to Referrals
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div id="rejectModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
            <div class="bg-gray-800 rounded-2xl shadow-2xl border border-gray-700 max-w-md w-full p-8">
                <h3 class="text-2xl font-bold text-gray-100 mb-4">Reject Referral</h3>
                
                <form action="{{ route('admin.referrals.reject', $referral) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="reason" class="block text-sm font-semibold text-gray-300 mb-2">Reason</label>
                        <textarea name="reason" id="reason" required class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-gray-100 focus:outline-none focus:ring-2 focus:ring-red-500 transition" placeholder="Enter reason for rejection" rows="4"></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" onclick="hideRejectModal()" class="flex-1 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 font-bold rounded-lg transition">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition">
                            Reject
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Copied to clipboard!');
        });
    }

    function showRejectModal() {
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function hideRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection
