@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 mb-2">Your Referral Program</h1>
            <p class="text-sm sm:text-base text-gray-600">Earn 5,000 UGX for every friend who joins Elite SACCO</p>
        </div>

        <!-- Referral Code & Link Card -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl sm:rounded-2xl shadow-lg sm:shadow-2xl p-4 sm:p-6 lg:p-8 mb-6 sm:mb-8 text-gray-900">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                <!-- Referral Code -->
                <div>
                    <p class="text-xs sm:text-sm font-semibold opacity-90 mb-2">YOUR REFERRAL CODE</p>
                    <div class="flex items-center gap-2 sm:gap-3">
                        @php
                            $referralCode = Auth::user()->referral_code;
                            if (!$referralCode) {
                                // Generate code if user doesn't have one
                                app('App\Services\ReferralService')->generateReferralCode(Auth::user());
                                $referralCode = Auth::user()->fresh()->referral_code;
                            }
                        @endphp
                        <div class="text-2xl sm:text-3xl lg:text-4xl font-bold break-all">{{ $referralCode }}</div>
                        <button onclick="copyToClipboard('{{ $referralCode }}')" class="p-2 bg-gray-900/30 rounded-lg hover:bg-gray-900/50 transition flex-shrink-0">
                            <i class="fas fa-copy text-sm sm:text-base"></i>
                        </button>
                    </div>
                    <p class="text-xs sm:text-sm mt-2 opacity-90">Share this code with your friends</p>
                </div>

                <!-- Referral Link -->
                <div>
                    <p class="text-xs sm:text-sm font-semibold opacity-90 mb-2">YOUR REFERRAL LINK</p>
                    <div class="flex items-center gap-2 sm:gap-3">
                        <input type="text" readonly value="{{ route('register', ['ref' => $referralCode]) }}" 
                            class="flex-1 px-2 sm:px-4 py-1.5 sm:py-2 bg-gray-900/30 rounded-lg border border-gray-900/50 text-xs sm:text-sm text-gray-900 font-mono min-w-0"
                            id="referralLink">
                        <button onclick="copyToClipboard(document.getElementById('referralLink').value)" class="p-2 bg-gray-900/30 rounded-lg hover:bg-gray-900/50 transition flex-shrink-0">
                            <i class="fas fa-copy text-sm sm:text-base"></i>
                        </button>
                    </div>
                    <p class="text-xs sm:text-sm mt-2 opacity-90">Share this link directly</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            <!-- Total Referrals -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <h3 class="text-gray-700 text-xs sm:text-sm font-semibold">Total Referrals</h3>
                    <i class="fas fa-users text-green-500 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $stats['total_referrals'] }}</p>
                <p class="text-gray-600 text-xs mt-1 sm:mt-2">
                    <span class="text-green-600">{{ $stats['approved_referrals'] }}</span> approved
                </p>
            </div>

            <!-- Total Bonuses Earned -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <h3 class="text-gray-700 text-xs sm:text-sm font-semibold">Total Bonuses Earned</h3>
                    <i class="fas fa-gift text-yellow-500 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['total_bonuses']) }}</p>
                <p class="text-gray-600 text-xs mt-1 sm:mt-2">UGX</p>
            </div>

            <!-- Available Balance -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <h3 class="text-gray-700 text-xs sm:text-sm font-semibold">Available Balance</h3>
                    <i class="fas fa-wallet text-blue-500 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['available_balance']) }}</p>
                <p class="text-gray-600 text-xs mt-1 sm:mt-2">UGX</p>
            </div>

            <!-- Awarded Bonuses -->
            <div class="bg-white rounded-lg sm:rounded-xl shadow-sm sm:shadow p-4 sm:p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-3 sm:mb-4">
                    <h3 class="text-gray-700 text-xs sm:text-sm font-semibold">Awarded Bonuses</h3>
                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-2xl"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ number_format($stats['awarded_bonuses']) }}</p>
                <p class="text-gray-600 text-xs mt-1 sm:mt-2">UGX</p>
            </div>
        </div>

        <!-- Withdrawal Section -->
        @if($stats['available_balance'] >= 10000)
        <div class="bg-white rounded-lg sm:rounded-2xl shadow-sm sm:shadow border border-gray-200 mb-6 sm:mb-8">
            <div class="p-3 sm:p-4 lg:p-6 border-b border-gray-200">
                <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-money-bill-wave text-green-500 text-sm sm:text-base"></i> Withdraw Bonus
                </h2>
            </div>
            <div class="p-3 sm:p-4 lg:p-6">
                <form action="{{ route('member.referrals.withdraw') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Mobile Money Number</label>
                            <input type="text" name="mobile_number" required 
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm sm:text-base"
                                placeholder="0700000000">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Amount (UGX)</label>
                            <input type="number" name="amount" min="10000" max="{{ $stats['available_balance'] }}" required 
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm sm:text-base"
                                placeholder="10000">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-semibold transition text-sm sm:text-base">
                            <i class="fas fa-paper-plane mr-2"></i>Request Withdrawal
                        </button>
                        <p class="text-xs text-gray-600 mt-2">Minimum withdrawal: 10,000 UGX</p>
                    </div>
                </form>
            </div>
        </div>
        @elseif($stats['available_balance'] > 0)
        <div class="bg-white rounded-lg sm:rounded-2xl shadow-sm sm:shadow border border-gray-200 mb-6 sm:mb-8">
            <div class="p-3 sm:p-4 lg:p-6 border-b border-gray-200">
                <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500 text-sm sm:text-base"></i> Withdrawal Information
                </h2>
            </div>
            <div class="p-3 sm:p-4 lg:p-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 sm:p-4">
                    <p class="text-blue-800 text-xs sm:text-sm">
                        <i class="fas fa-info-circle mr-2"></i>
                        You need at least 10,000 UGX to make a withdrawal. Your current balance is {{ number_format($stats['available_balance']) }} UGX.
                    </p>
                    <p class="text-blue-700 text-xs mt-2">
                        Refer more friends to increase your balance!
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Withdrawal History -->
        @php
            $withdrawals = Auth::user()->referralWithdrawals()->latest()->take(5)->get();
        @endphp
        @if($withdrawals->count() > 0)
        <div class="bg-white rounded-lg sm:rounded-2xl shadow-sm sm:shadow border border-gray-200 mb-6 sm:mb-8">
            <div class="p-3 sm:p-4 lg:p-6 border-b border-gray-200">
                <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-blue-500 text-sm sm:text-base"></i> Recent Withdrawals
                </h2>
            </div>
            <div class="p-3 sm:p-4 lg:p-6">
                <div class="space-y-2 sm:space-y-3">
                    @foreach($withdrawals as $withdrawal)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-2 sm:p-3 bg-gray-50 rounded-lg gap-2">
                            <div class="flex-1">
                                <p class="font-semibold text-xs sm:text-sm">{{ number_format($withdrawal->amount) }} UGX</p>
                                <p class="text-xs text-gray-600">{{ $withdrawal->mobile_number }}</p>
                                <p class="text-xs text-gray-500">{{ $withdrawal->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="flex-shrink-0">
                                @if($withdrawal->status === 'pending')
                                    <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                                @elseif($withdrawal->status === 'approved')
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Approved</span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Rejected</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Your Referrals Table/Cards -->
        <div class="bg-white rounded-lg sm:rounded-2xl shadow-sm sm:shadow border border-gray-200 overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-list text-green-500"></i> Your Referrals
                </h2>
            </div>

            <!-- Desktop View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Referred User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Date Referred</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700">Bonus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($referrals as $referral)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-green-100 border border-green-300 flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-user text-green-600 text-sm"></i>
                                        </div>
                                        <span class="text-gray-800 font-medium text-sm">{{ $referral->referee->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $referral->referee->email }}</td>
                                <td class="px-6 py-4 text-gray-600 text-sm">{{ $referral->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4">
                                    @if($referral->status === 'approved')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 border border-green-300">
                                            <i class="fas fa-check-circle"></i> Approved
                                        </span>
                                    @elseif($referral->status === 'pending')
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 border border-blue-300">
                                            <i class="fas fa-hourglass"></i> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 border border-red-300">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($referral->bonus && $referral->bonus->isAwarded())
                                        <span class="text-green-600 font-semibold text-sm">+5,000 UGX</span>
                                    @elseif($referral->bonus)
                                        <span class="text-gray-600 text-sm">Pending Award</span>
                                    @else
                                        <span class="text-gray-500 text-sm">--</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                                        <p class="text-sm">You haven't referred anyone yet.</p>
                                        <p class="text-xs mt-2">Share your referral code or link to start earning bonuses!</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse($referrals as $referral)
                    <div class="p-4 sm:p-6">
                        <!-- User Header -->
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 border border-green-300 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-green-600 text-sm"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-gray-800 font-semibold text-sm">{{ $referral->referee->name }}</p>
                                <p class="text-gray-600 text-xs truncate">{{ $referral->referee->email }}</p>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="mb-4 pb-4 border-b border-gray-200">
                            @if($referral->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 border border-green-300">
                                    <i class="fas fa-check-circle"></i> Approved
                                </span>
                            @elseif($referral->status === 'pending')
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 border border-blue-300">
                                    <i class="fas fa-hourglass"></i> Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 border border-red-300">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            @endif
                        </div>

                        <!-- Date and Bonus Grid -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Date Referred</p>
                                <p class="text-gray-800 text-xs mt-1">{{ $referral->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-xs font-semibold">Bonus</p>
                                @if($referral->bonus && $referral->bonus->isAwarded())
                                    <p class="text-green-600 font-semibold text-xs mt-1">+5,000 UGX</p>
                                @elseif($referral->bonus)
                                    <p class="text-gray-600 text-xs mt-1">Pending</p>
                                @else
                                    <p class="text-gray-500 text-xs mt-1">--</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-inbox text-4xl mb-4 block text-gray-300"></i>
                        <p class="text-gray-600 text-sm">You haven't referred anyone yet.</p>
                        <p class="text-gray-600 text-xs mt-2">Share your referral code or link to start earning bonuses!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        // Try modern clipboard API first
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                showCopyNotification('Copied to clipboard!');
            }).catch(() => {
                // Fallback to older method
                copyToClipboardFallback(text);
            });
        } else {
            // Fallback for older browsers
            copyToClipboardFallback(text);
        }
    }

    function copyToClipboardFallback(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            showCopyNotification('Copied to clipboard!');
        } catch (err) {
            showCopyNotification('Failed to copy. Please try again.', 'error');
        }
        document.body.removeChild(textarea);
    }

    function showCopyNotification(message, type = 'success') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-semibold z-50 ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;
        notification.textContent = message;
        notification.style.animation = 'slideIn 0.3s ease-out';
        
        document.body.appendChild(notification);
        
        // Remove after 2 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 2000);
    }

    function togglePassword(fieldId, iconId) {
        const passwordField = document.getElementById(fieldId);
        const toggleIcon = document.getElementById(iconId);
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

<style>
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
</style>
@endsection
