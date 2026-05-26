<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    protected ReferralService $referralService;

    public function __construct(ReferralService $referralService)
    {
        $this->referralService = $referralService;
    }

    /**
     * Show registration form for current user.
     */
    public function show()
    {
        $user = Auth::user();
        $currentYear = now()->year;

        $membership = Membership::where('user_id', $user->id)
            ->where('membership_year', $currentYear)
            ->first();

        // If membership is approved, redirect to member dashboard
        if ($membership && $membership->isApproved()) {
            return redirect()->route('member.dashboard')->with('success', 'Your membership has been approved! Welcome to Elite SACCO.');
        }

        return view('member.membership.show', compact('membership', 'currentYear'));
    }

    /**
     * Submit registration fee payment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'payment_details' => 'required|string',
            'payment_proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $user = Auth::user();
        $currentYear = now()->year;

        $membership = Membership::firstOrCreate(
            ['user_id' => $user->id, 'membership_year' => $currentYear],
            ['registration_fee' => 20000] // Default registration fee (UGX 20,000 yearly)
        );

        // Store payment proof
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $fileName = 'membership_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/payments/membership'), $fileName);
            $membership->payment_proof = 'images/payments/membership/' . $fileName;
        }

        $membership->payment_details = $request->payment_details;
        $membership->registration_status = 'pending';
        $membership->save();

        return redirect()->back()->with('success', 'Registration fee payment submitted. Awaiting admin approval.');
    }

    /**
     * Get approved memberships for admin.
     */
    public function index()
    {
        $memberships = Membership::with(['user' => function($query) {
                $query->withTrashed(); // Include soft deleted users
            }, 'approvedByUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.memberships.index', compact('memberships'));
    }

    /**
     * Approve membership registration.
     */
    public function approve(Membership $membership)
    {
        $membership->registration_status = 'approved';
        $membership->approved_by = Auth::id();
        $membership->approved_at = now();
        $membership->save();

        // Update user status to active
        $membership->user->update(['status' => 'active']);

        // Award referral bonus if applicable
        $this->referralService->awardBonusOnApproval($membership->user);

        return redirect()->back()->with('success', 'Membership approved successfully.');
    }

    /**
     * Reject membership registration.
     */
    public function reject(Request $request, Membership $membership)
    {
        $request->validate(['reason' => 'required|string']);

        $membership->registration_status = 'rejected';
        $membership->save();

        return redirect()->back()->with('success', 'Membership rejected.');
    }

    /**
     * Show member dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $currentYear = now()->year;

        $membership = Membership::where('user_id', $user->id)
            ->where('membership_year', $currentYear)
            ->first();

        // Get member statistics
        $totalSavings = $user->memberships()
            ->with('savings')
            ->get()
            ->sum(function ($membership) {
                return $membership->savings()->where('status', 'approved')->sum('amount');
            });

        $pendingSavings = $user->memberships()
            ->with('savings')
            ->get()
            ->sum(function ($membership) {
                return $membership->savings()->where('status', 'pending')->sum('amount');
            });

        // Get approved loans only
        $approvedLoans = $user->memberships()
            ->with('loans')
            ->get()
            ->flatMap(function ($membership) {
                return $membership->loans()->whereIn('status', ['approved', 'active'])->get();
            });

        $totalLoans = $approvedLoans->sum('total_amount');
        $totalRepaid = $approvedLoans->sum('amount_paid');
        $outstandingBalance = $approvedLoans->sum('balance');

        return view('member.dashboard', compact('membership', 'currentYear', 'totalSavings', 'pendingSavings', 'totalLoans', 'totalRepaid', 'outstandingBalance'));
    }
}
