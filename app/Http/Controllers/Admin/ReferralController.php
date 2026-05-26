<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\ReferralBonus;
use App\Models\ReferralWithdrawal;
use App\Models\User;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    /**
     * Show referrals list for admin.
     */
    public function index(Request $request)
    {
        $query = Referral::with([
                'referrer' => function($query) {
                    $query->withTrashed();
                },
                'referee' => function($query) {
                    $query->withTrashed();
                },
                'bonus'
            ])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->status && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $referrals = $query->paginate(20);

        $stats = [
            'total' => Referral::count(),
            'approved' => Referral::where('status', 'approved')->count(),
            'pending' => Referral::where('status', 'pending')->count(),
            'rejected' => Referral::where('status', 'rejected')->count(),
        ];

        return view('admin.referrals.index', compact('referrals', 'stats'));
    }

    /**
     * Show referral bonuses tracking.
     */
    public function bonuses(Request $request)
    {
        $query = ReferralBonus::with([
                'member' => function($query) {
                    $query->withTrashed();
                },
                'referral.referee' => function($query) {
                    $query->withTrashed();
                }
            ])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->status && in_array($request->status, ['pending', 'awarded', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        $bonuses = $query->paginate(20);

        $stats = [
            'total_pending' => ReferralBonus::where('status', 'pending')->count(),
            'total_awarded' => ReferralBonus::where('status', 'awarded')->count(),
            'total_cancelled' => ReferralBonus::where('status', 'cancelled')->count(),
            'total_bonus_amount' => ReferralBonus::where('status', 'awarded')->sum('amount'),
        ];

        return view('admin.referrals.bonuses', compact('bonuses', 'stats'));
    }

    /**
     * Show withdrawal requests.
     */
    public function withdrawals(Request $request)
    {
        $query = ReferralWithdrawal::with([
                'user' => function($query) {
                    $query->withTrashed();
                }
            ])
            ->orderBy('created_at', 'desc');

        if ($request->status && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->paginate(15);

        return view('admin.referrals.withdrawals', compact('withdrawals'));
    }

    /**
     * View referral details.
     */
    public function show(Referral $referral)
    {
        $referral->load([
            'referrer' => function($query) {
                $query->withTrashed();
            },
            'referee' => function($query) {
                $query->withTrashed();
            },
            'bonus'
        ]);

        return view('admin.referrals.show', compact('referral'));
    }

    /**
     * Approve a referral.
     */
    public function approve(Referral $referral)
    {
        if ($referral->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending referrals can be approved.');
        }

        $referral->approve();

        return redirect()->back()->with('success', 'Referral approved successfully.');
    }

    /**
     * Reject a referral.
     */
    public function reject(Request $request, Referral $referral)
    {
        $request->validate(['reason' => 'required|string']);

        $referral->reject();

        // If bonus was created, cancel it
        if ($referral->bonus) {
            $referral->bonus->cancel($request->reason);
        }

        return redirect()->back()->with('success', 'Referral rejected successfully.');
    }

    /**
     * Award a bonus manually.
     */
    public function awardBonus(ReferralBonus $bonus)
    {
        if ($bonus->isAwarded()) {
            return redirect()->back()->with('error', 'This bonus has already been awarded.');
        }

        $bonus->award();

        // Add to member's savings
        $member = $bonus->member()->first();
        $currentMembership = $member->memberships()
            ->where('registration_status', 'approved')
            ->where('membership_year', date('Y'))
            ->first();

        if ($currentMembership) {
            $member->savings()->create([
                'membership_id' => $currentMembership->id,
                'amount' => $bonus->amount,
                'savings_year' => date('Y'),
                'week_number' => date('W'),
                'payment_method' => 'bonus',
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
        }

        return redirect()->back()->with('success', 'Bonus awarded successfully. UGX ' . number_format($bonus->amount) . ' has been added to member\'s account.');
    }

    /**
     * Cancel a bonus.
     */
    public function cancelBonus(Request $request, ReferralBonus $bonus)
    {
        $request->validate(['reason' => 'required|string']);

        if ($bonus->status === 'cancelled') {
            return redirect()->back()->with('error', 'This bonus has already been cancelled.');
        }

        $bonus->cancel($request->reason);

        return redirect()->back()->with('success', 'Bonus cancelled successfully.');
    }

    /**
     * Approve withdrawal.
     */
    public function approveWithdrawal(ReferralWithdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending withdrawals can be approved.');
        }

        $withdrawal->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Withdrawal approved successfully.');
    }

    /**
     * Reject withdrawal.
     */
    public function rejectWithdrawal(Request $request, ReferralWithdrawal $withdrawal)
    {
        $request->validate(['reason' => 'required|string']);

        $withdrawal->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason
        ]);

        return redirect()->back()->with('success', 'Withdrawal rejected successfully.');
    }

    /**
     * Get referral analytics dashboard.
     */
    public function analytics()
    {
        $stats = [
            'total_referrals' => Referral::count(),
            'approved_referrals' => Referral::where('status', 'approved')->count(),
            'pending_referrals' => Referral::where('status', 'pending')->count(),
            'rejected_referrals' => Referral::where('status', 'rejected')->count(),
            'total_bonuses_awarded' => ReferralBonus::where('status', 'awarded')->sum('amount'),
            'total_bonuses_pending' => ReferralBonus::where('status', 'pending')->sum('amount'),
            'average_bonus' => ReferralBonus::where('status', 'awarded')->avg('amount') ?? 0,
        ];

        // Top referrers
        $topReferrers = User::withCount(['referrals' => function ($query) {
            $query->where('status', 'approved');
        }])
            ->where('referrals_count', '>', 0)
            ->orderBy('referrals_count', 'desc')
            ->limit(10)
            ->get();

        // Recent referrals
        $recentReferrals = Referral::with([
                'referrer' => function($query) {
                    $query->withTrashed();
                },
                'referee' => function($query) {
                    $query->withTrashed();
                }
            ])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.referrals.analytics', compact('stats', 'topReferrers', 'recentReferrals'));
    }
}
