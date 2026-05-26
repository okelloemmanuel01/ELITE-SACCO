<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    /**
     * Show savings dashboard for member.
     */
    public function index()
    {
        $user = Auth::user();
        $currentYear = now()->year;

        $savings = Saving::where('user_id', $user->id)
            ->where('savings_year', $currentYear)
            ->orderBy('week_number')
            ->get();

        $totalSavings = $savings->where('status', 'approved')->sum('amount');
        $pendingSavings = $savings->where('status', 'pending')->sum('amount');

        return view('member.savings.index', compact('savings', 'totalSavings', 'pendingSavings', 'currentYear'));
    }

    /**
     * Show form to add new saving.
     */
    public function create()
    {
        $currentYear = now()->year;
        $currentWeek = now()->weekOfYear;

        return view('member.savings.create', compact('currentYear', 'currentWeek'));
    }

    /**
     * Store new saving.
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'week_number' => 'required|integer|between:1,52',
            'payment_method' => 'required|in:mobile_money,debit_card,bank_transfer',
            'payment_proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $user = Auth::user();
        $currentYear = now()->year;

        // Check if user has active membership
        $membership = Membership::where('user_id', $user->id)
            ->where('membership_year', $currentYear)
            ->where('registration_status', 'approved')
            ->firstOrFail();

        // Check for duplicate saving in same week
        $existingSaving = Saving::where('user_id', $user->id)
            ->where('savings_year', $currentYear)
            ->where('week_number', $request->week_number)
            ->first();

        if ($existingSaving) {
            return redirect()->back()->with('error', 'You already have a saving for this week.');
        }

        $saving = new Saving([
            'user_id' => $user->id,
            'membership_id' => $membership->id,
            'savings_year' => $currentYear,
            'week_number' => $request->week_number,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $fileName = 'saving_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/payments/savings'), $fileName);
            $saving->payment_proof = 'images/payments/savings/' . $fileName;
        }

        $saving->save();

        return redirect()->route('member.savings.index')->with('success', 'Saving submitted for approval.');
    }

    /**
     * View all savings for admin approval.
     */
    public function viewAll()
    {
        $savings = Saving::with(['user', 'membership', 'approvedByUser'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.savings.index', compact('savings'));
    }

    /**
     * Approve saving.
     */
    public function approve(Saving $saving)
    {
        $saving->status = 'approved';
        $saving->approved_by = Auth::id();
        $saving->approved_at = now();
        $saving->save();

        return redirect()->back()->with('success', 'Saving approved.');
    }

    /**
     * Reject saving.
     */
    public function reject(Request $request, Saving $saving)
    {
        $request->validate(['reason' => 'required|string']);

        $saving->status = 'rejected';
        $saving->rejection_reason = $request->reason;
        $saving->save();

        return redirect()->back()->with('success', 'Saving rejected.');
    }

    /**
     * Get saving history for member.
     */
    public function history()
    {
        $user = Auth::user();
        $savings = Saving::where('user_id', $user->id)
            ->orderBy('savings_year', 'desc')
            ->orderBy('week_number', 'desc')
            ->paginate(20);

        return view('member.savings.history', compact('savings'));
    }
}
