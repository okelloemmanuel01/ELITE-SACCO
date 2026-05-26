<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\LoanInterestLog;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class LoanController extends Controller
{
    use AuthorizesRequests;
    /**
     * Show loans dashboard for member.
     */
    public function index()
    {
        $user = Auth::user();

        $activeLoans = Loan::where('user_id', $user->id)
            ->where('status', 'active')
            ->get();

        $allLoans = Loan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('member.loans.index', compact('activeLoans', 'allLoans'));
    }

    /**
     * Show form to apply for loan.
     */
    public function create()
    {
        $user = Auth::user();
        $currentYear = now()->year;

        // Check if user has approved membership
        $membership = Membership::where('user_id', $user->id)
            ->where('membership_year', $currentYear)
            ->where('registration_status', 'approved')
            ->firstOrFail();

        return view('member.loans.create', compact('membership'));
    }

    /**
     * Apply for loan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'loan_type' => 'required|in:two_week,monthly',
            'principal_amount' => 'required|numeric|min:100',
        ]);

        $user = Auth::user();
        $currentYear = now()->year;

        $membership = Membership::where('user_id', $user->id)
            ->where('membership_year', $currentYear)
            ->where('registration_status', 'approved')
            ->firstOrFail();

        $loanType = $request->loan_type;
        $principalAmount = $request->principal_amount;

        // Calculate interest and due date
        if ($loanType === 'two_week') {
            $interestRate = 10;
            $days = 14;
            $dueDate = now()->addDays(14);
        } else {
            $interestRate = 15;
            $days = 30;
            $dueDate = now()->addDays(30);
        }

        $interestAmount = ($principalAmount * $interestRate) / 100;
        $totalAmount = $principalAmount + $interestAmount;

        $loan = Loan::create([
            'user_id' => $user->id,
            'membership_id' => $membership->id,
            'principal_amount' => $principalAmount,
            'loan_type' => $loanType,
            'interest_rate' => $interestRate,
            'interest_amount' => $interestAmount,
            'total_amount' => $totalAmount,
            'start_date' => now(),
            'due_date' => $dueDate,
            'status' => 'pending',
            'balance' => $totalAmount,
        ]);

        return redirect()->route('member.loans.index')->with('success', 'Loan application submitted. Awaiting admin approval.');
    }

    /**
     * Show loan details.
     */
    public function show(Loan $loan)
    {
        $this->authorize('view', $loan);

        $repayments = $loan->repayments()->orderBy('created_at', 'desc')->get();
        $interestLogs = $loan->interestLogs()->orderBy('date', 'desc')->limit(30)->get();

        return view('member.loans.show', compact('loan', 'repayments', 'interestLogs'));
    }

    /**
     * Get pending loans for admin approval.
     */
    public function pending()
    {
        $loans = Loan::with(['user', 'membership'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.loans.pending', compact('loans'));
    }

    /**
     * Approve loan.
     */
    public function approve(Loan $loan)
    {
        $loan->status = 'approved';
        $loan->approved_by = Auth::id();
        $loan->approved_at = now();
        $loan->save();

        return redirect()->back()->with('success', 'Loan approved.');
    }

    /**
     * Reject loan.
     */
    public function reject(Request $request, Loan $loan)
    {
        $request->validate(['reason' => 'required|string']);

        $loan->status = 'rejected';
        $loan->rejection_reason = $request->reason;
        $loan->save();

        return redirect()->back()->with('success', 'Loan rejected.');
    }

    /**
     * Activate approved loan (when member is ready to use it).
     */
    public function activate(Loan $loan)
    {
        $this->authorize('update', $loan);

        if ($loan->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved loans can be activated.');
        }

        $loan->status = 'active';
        $loan->save();

        // Generate initial interest log
        $this->generateInterestLog($loan);

        return redirect()->back()->with('success', 'Loan activated.');
    }

    /**
     * Submit loan repayment.
     */
    public function submitRepayment(Request $request, Loan $loan)
    {
        $this->authorize('update', $loan);

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:mobile_money,debit_card,bank_transfer,cash',
            'payment_proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $repayment = new LoanRepayment([
            'loan_id' => $loan->id,
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $fileName = 'repayment_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/payments/repayments'), $fileName);
            $repayment->payment_proof = 'images/payments/repayments/' . $fileName;
        }

        $repayment->save();

        return redirect()->back()->with('success', 'Repayment submitted for approval.');
    }

    /**
     * Approve loan repayment.
     */
    public function approveRepayment(LoanRepayment $repayment)
    {
        // If repayment was soft-deleted, restore it first
        if ($repayment->trashed()) {
            $repayment->restore();
        }
        
        // Ensure loan is loaded by re-fetching with relationship if not already loaded
        if (!$repayment->relationLoaded('loan')) {
            $repayment->load('loan');
        }
        
        // Get the associated loan
        $loan = $repayment->loan;
        
        // Fallback: Query by loan_id if relationship didn't work
        if (!$loan && $repayment->loan_id) {
            $loan = Loan::find($repayment->loan_id);
        }
        
        // Fallback: Find by user's most recent active/approved loan (repayments only work on these statuses)
        if (!$loan && $repayment->user_id) {
            $loan = Loan::where('user_id', $repayment->user_id)
                ->whereIn('status', ['approved', 'active'])
                ->latest('updated_at')
                ->first();
        }

        if (!$loan) {
            Log::warning("Could not find loan for repayment {$repayment->id}. Loan ID: {$repayment->loan_id}, User ID: {$repayment->user_id}");
            return redirect()->back()->with('error', 'Could not find loan for this repayment. Please try again.');
        }

        // Update repayment
        $repayment->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        // Update loan
        $loan->amount_paid = ($loan->amount_paid ?? 0) + (float)$repayment->amount;
        $loan->balance = ($loan->balance ?? 0) - (float)$repayment->amount;

        if ($loan->balance <= 0) {
            $loan->status = 'completed';
        }

        $loan->save();

        return redirect()->back()->with('success', 'Repayment approved successfully.');
    }

    /**
     * Record loan repayment from admin (for member analytics page).
     * Automatically approves the repayment and updates the loan.
     */
    public function recordRepayment(Request $request, Loan $loan)
    {
        // Only admins can record repayments from the analytics page
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:mobile_money,debit_card,bank_transfer,cash,savings_deduction',
        ]);

        $user = $loan->user;
        $amount = $request->amount;
        
        // If payment method is savings deduction, validate savings balance
        if ($request->payment_method === 'savings_deduction') {
            $totalSavings = $user->savings()->where('status', 'approved')->sum('amount');
            
            if ($totalSavings < $amount) {
                return back()->with('error', 'Insufficient savings balance. Available: ' . number_format($totalSavings) . ' UGX');
            }
            
            // Check if amount doesn't exceed loan balance
            if ($amount > $loan->balance) {
                return back()->with('error', 'Payment amount exceeds loan balance of ' . number_format($loan->balance) . ' UGX');
            }
            
            // Deduct from user's savings (create negative saving entry)
            $currentMembership = $user->memberships()
                ->where('registration_status', 'approved')
                ->where('membership_year', date('Y'))
                ->first();
                
            if ($currentMembership) {
                // Check if a savings record already exists for this week
                $existingSaving = \App\Models\Saving::where('user_id', $user->id)
                    ->where('savings_year', date('Y'))
                    ->where('week_number', date('W'))
                    ->first();
                    
                if ($existingSaving) {
                    // Update existing record by reducing the amount
                    $existingSaving->amount -= $amount;
                    $existingSaving->save();
                } else {
                    // Create new negative savings entry
                    \App\Models\Saving::create([
                        'user_id' => $user->id,
                        'membership_id' => $currentMembership->id,
                        'amount' => -$amount,
                        'savings_year' => date('Y'),
                        'week_number' => date('W'),
                        'payment_method' => 'loan_payment_deduction',
                        'status' => 'approved',
                        'approved_at' => now(),
                        'approved_by' => Auth::id(),
                    ]);
                }
            }
        }

        $repayment = new LoanRepayment([
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $repayment->save();

        // Update loan immediately
        $loan->amount_paid = ($loan->amount_paid ?? 0) + (float)$request->amount;
        $loan->balance = ($loan->balance ?? 0) - (float)$request->amount;

        if ($loan->balance <= 0) {
            $loan->status = 'completed';
            $loan->balance = 0;
        }

        $loan->save();

        $message = $request->payment_method === 'savings_deduction' 
            ? 'Loan payment of ' . number_format($amount) . ' UGX deducted from member savings and recorded successfully.'
            : 'Repayment recorded and approved successfully.';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Reject loan repayment.
     */
    public function rejectRepayment(Request $request, LoanRepayment $repayment)
    {
        $request->validate(['reason' => 'required|string']);

        // If repayment was soft-deleted, restore it first
        if ($repayment->trashed()) {
            $repayment->restore();
        }

        $repayment->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
        ]);

        return redirect()->back()->with('success', 'Repayment rejected successfully.');
    }

    /**
     * Generate daily interest log for active loans.
     * This should be run as a scheduled command.
     */
    public function generateInterestLog(Loan $loan)
    {
        if ($loan->status !== 'active') {
            return;
        }

        $today = now()->toDateString();
        $existingLog = LoanInterestLog::where('loan_id', $loan->id)
            ->where('date', $today)
            ->exists();

        if ($existingLog) {
            return;
        }

        $previousLog = LoanInterestLog::where('loan_id', $loan->id)
            ->orderBy('date', 'desc')
            ->first();

        $dailyInterestRate = $loan->calculateDailyInterest();
        $dailyInterest = $loan->balance * $dailyInterestRate;

        $cumulativeInterest = ($previousLog ? $previousLog->cumulative_interest : 0) + $dailyInterest;
        $newBalance = $loan->balance + $dailyInterest;

        LoanInterestLog::create([
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'date' => $today,
            'daily_interest' => $dailyInterest,
            'cumulative_interest' => $cumulativeInterest,
            'balance' => $newBalance,
        ]);
    }

    /**
     * Get pending repayments for admin approval.
     */
    public function pendingRepayments()
    {
        $repayments = LoanRepayment::with(['loan', 'user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.loans.pending-repayments', compact('repayments'));
    }
}
