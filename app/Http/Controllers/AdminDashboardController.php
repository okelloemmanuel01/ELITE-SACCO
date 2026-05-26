<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Membership;
use App\Models\Saving;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        try {
            $currentYear = now()->year;

            // Count only active members (not soft deleted)
            $totalMembers = User::where('role', 'member')
                ->where('status', 'active')
                ->count();

            $pendingMemberships = Membership::where('registration_status', 'pending')
                ->count();

            // Only count approved savings from existing users (not soft deleted)
            $totalSavings = Saving::where('status', 'approved')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->sum('amount') ?? 0;

            // Count loans that are active or approved with payments from existing users
            $activeLoanCount = Loan::whereIn('status', ['active', 'approved'])
                ->where('balance', '>', 0)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->count();

            // Calculate total outstanding balance for active loans from existing users
            $totalLoanAmount = Loan::whereIn('status', ['active', 'approved'])
                ->where('balance', '>', 0)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->sum('balance') ?? 0;

            // Count loans with pending repayments from existing users
            $pendingRepayments = Loan::whereIn('status', ['active', 'approved'])
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->whereHas('repayments', function ($query) {
                    $query->where('status', 'pending');
                })
                ->count();

            // Calculate total interest earned
            $totalInterestEarned = Loan::where('status', 'completed')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->sum(DB::raw('total_amount - principal_amount')) ?? 0;

            // Add interest from active loans (proportional interest from payments)
            $activeLoansInterest = Loan::whereIn('status', ['approved', 'active'])
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->get()
                ->sum(function($loan) {
                    // If amount paid exceeds principal, the excess is interest
                    if ($loan->amount_paid > $loan->principal_amount) {
                        return $loan->amount_paid - $loan->principal_amount;
                    }
                    // If payment is less than principal, calculate proportional interest
                    elseif ($loan->amount_paid > 0 && $loan->total_amount > 0) {
                        $paymentRatio = $loan->amount_paid / $loan->total_amount;
                        $totalInterest = $loan->total_amount - $loan->principal_amount;
                        return $totalInterest * $paymentRatio;
                    }
                    return 0;
                });

            $totalInterestEarned += $activeLoansInterest;

            return view('admin.dashboard', compact(
                'totalMembers',
                'pendingMemberships',
                'totalSavings',
                'activeLoanCount',
                'totalLoanAmount',
                'pendingRepayments',
                'totalInterestEarned',
                'currentYear'
            ));
        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            return view('admin.dashboard')->with('error', 'Unable to load dashboard data.');
        }
    }

    /**
     * Get member analytics.
     */
    public function memberAnalytics(User $user)
    {
        try {
            $currentYear = now()->year;

            // Get total approved savings for this user
            $totalSavings = Saving::where('user_id', $user->id)
                ->where('status', 'approved')
                ->sum('amount') ?? 0;

            // Get savings grouped by year
            $savingsByYear = Saving::where('user_id', $user->id)
                ->where('status', 'approved')
                ->selectRaw('savings_year, SUM(amount) as total')
                ->groupBy('savings_year')
                ->orderBy('savings_year', 'desc')
                ->get();

            // Get all loans for this user
            $loans = Loan::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // Calculate loan totals safely
            $approvedLoans = $loans->whereIn('status', ['approved', 'active', 'completed']);
            $totalLoanAmount = $approvedLoans->sum('total_amount') ?? 0;
            $totalRepaid = $approvedLoans->sum('amount_paid') ?? 0;

            return view('admin.members.analytics', compact(
                'user',
                'totalSavings',
                'savingsByYear',
                'loans',
                'totalLoanAmount',
                'totalRepaid'
            ));
        } catch (\Exception $e) {
            \Log::error('Member analytics error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Unable to load member analytics.');
        }
    }

    /**
     * Get savings analytics for all members.
     */
    public function savingsAnalytics()
    {
        try {
            $currentYear = now()->year;

            $monthlyData = Saving::where('status', 'approved')
                ->where('savings_year', $currentYear)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
                ->groupBy('month')
                ->get();

            $memberSavings = Saving::where('status', 'approved')
                ->where('savings_year', $currentYear)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->with('user')
                ->selectRaw('user_id, SUM(amount) as total')
                ->groupBy('user_id')
                ->orderByDesc('total')
                ->paginate(20);

            return view('admin.analytics.savings', compact('monthlyData', 'memberSavings', 'currentYear'));
        } catch (\Exception $e) {
            \Log::error('Savings analytics error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Unable to load savings analytics.');
        }
    }

    /**
     * Get loan analytics.
     */
    public function loanAnalytics()
    {
        try {
            $totalLoans = Loan::whereHas('user', function($query) {
                $query->whereNull('deleted_at');
            })->count();
            
            $approvedLoans = Loan::where('status', 'approved')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })->count();
                
            $activeLoans = Loan::where('status', 'active')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })->count();
                
            $completedLoans = Loan::where('status', 'completed')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })->count();

            $loansByType = Loan::whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->selectRaw('loan_type, COUNT(*) as count, SUM(total_amount) as total_amount')
                ->groupBy('loan_type')
                ->get();

            $memberLoans = Loan::with('user')
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->selectRaw('user_id, COUNT(*) as loan_count, SUM(total_amount) as total_amount, SUM(amount_paid) as total_paid')
                ->groupBy('user_id')
                ->orderByDesc('total_amount')
                ->paginate(20);

            // Interest Analytics
            $interestAnalytics = $this->calculateInterestAnalytics();

            return view('admin.analytics.loans', compact(
                'totalLoans',
                'approvedLoans',
                'activeLoans',
                'completedLoans',
                'loansByType',
                'memberLoans',
                'interestAnalytics'
            ));
        } catch (\Exception $e) {
            \Log::error('Loan analytics error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Unable to load loan analytics.');
        }
    }

    /**
     * Calculate comprehensive interest analytics.
     */
    private function calculateInterestAnalytics()
    {
        // Get all loans from existing users
        $allLoans = Loan::whereHas('user', function($query) {
            $query->whereNull('deleted_at');
        })->whereIn('status', ['approved', 'active', 'completed'])->get();

        // Completed loans (fully paid)
        $completedLoans = $allLoans->where('status', 'completed');
        $totalInterestEarnedFromCompletedLoans = $completedLoans->sum(function($loan) {
            return $loan->total_amount - $loan->principal_amount;
        });

        // Active/Approved loans (partially paid or unpaid)
        $activeLoans = $allLoans->whereIn('status', ['approved', 'active']);
        $totalInterestFromActiveLoans = $activeLoans->sum(function($loan) {
            return $loan->total_amount - $loan->principal_amount;
        });

        // Interest already collected from active loans (based on payments)
        $interestCollectedFromActiveLoans = $activeLoans->sum(function($loan) {
            // If amount paid exceeds principal, the excess is interest
            if ($loan->amount_paid > $loan->principal_amount) {
                return $loan->amount_paid - $loan->principal_amount;
            }
            // If payment is less than principal, calculate proportional interest
            elseif ($loan->amount_paid > 0 && $loan->principal_amount > 0) {
                $paymentRatio = $loan->amount_paid / $loan->total_amount;
                $totalInterest = $loan->total_amount - $loan->principal_amount;
                return $totalInterest * $paymentRatio;
            }
            return 0;
        });

        // Pending interest (not yet collected)
        $pendingInterest = $totalInterestFromActiveLoans - $interestCollectedFromActiveLoans;

        // Total potential interest (all loans)
        $totalPotentialInterest = $allLoans->sum(function($loan) {
            return $loan->total_amount - $loan->principal_amount;
        });

        // Total interest earned so far
        $totalInterestEarned = $totalInterestEarnedFromCompletedLoans + $interestCollectedFromActiveLoans;

        // Interest by loan type
        $interestByType = [];
        foreach(['two_week', 'monthly'] as $type) {
            $typeLoans = $allLoans->where('loan_type', $type);
            $interestByType[$type] = [
                'total_loans' => $typeLoans->count(),
                'total_interest_potential' => $typeLoans->sum(function($loan) {
                    return $loan->total_amount - $loan->principal_amount;
                }),
                'interest_earned' => $typeLoans->sum(function($loan) {
                    if ($loan->status === 'completed') {
                        return $loan->total_amount - $loan->principal_amount;
                    } else {
                        // For active loans, calculate proportional interest
                        if ($loan->amount_paid > $loan->principal_amount) {
                            return $loan->amount_paid - $loan->principal_amount;
                        } elseif ($loan->amount_paid > 0 && $loan->total_amount > 0) {
                            $paymentRatio = $loan->amount_paid / $loan->total_amount;
                            $totalInterest = $loan->total_amount - $loan->principal_amount;
                            return $totalInterest * $paymentRatio;
                        }
                        return 0;
                    }
                }),
            ];
        }

        // Monthly interest collection trend (last 12 months)
        $monthlyTrend = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            
            // Interest from loans completed in this month
            $completedInMonth = Loan::where('status', 'completed')
                ->whereYear('updated_at', $date->year)
                ->whereMonth('updated_at', $date->month)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->sum(\DB::raw('total_amount - principal_amount'));

            // Interest from repayments made in this month (approximate)
            $repaymentsInMonth = \App\Models\LoanRepayment::where('status', 'approved')
                ->whereYear('approved_at', $date->year)
                ->whereMonth('approved_at', $date->month)
                ->whereHas('user', function($query) {
                    $query->whereNull('deleted_at');
                })
                ->sum('amount');

            $monthlyTrend[] = [
                'month' => $date->format('M Y'),
                'interest_earned' => $completedInMonth,
                'repayments' => $repaymentsInMonth
            ];
        }

        return [
            'total_interest_earned' => $totalInterestEarned,
            'interest_from_completed_loans' => $totalInterestEarnedFromCompletedLoans,
            'interest_from_active_loans' => $interestCollectedFromActiveLoans,
            'pending_interest' => $pendingInterest,
            'total_potential_interest' => $totalPotentialInterest,
            'interest_collection_rate' => $totalPotentialInterest > 0 ? ($totalInterestEarned / $totalPotentialInterest) * 100 : 0,
            'interest_by_type' => $interestByType,
            'monthly_trend' => $monthlyTrend,
            'completed_loans_count' => $completedLoans->count(),
            'active_loans_count' => $activeLoans->count(),
        ];
    }

    /**
     * Get all members with their savings.
     */
    public function membersSavingsReport()
    {
        $totalMembers = User::where('role', 'member')->count();

        $membersSavings = User::where('role', 'member')
            ->with(['memberships.savings'])
            ->get()
            ->map(function ($user) {
                $approvedSavings = $user->memberships()
                    ->with('savings')
                    ->get()
                    ->flatMap(function ($membership) {
                        return $membership->savings()->where('status', 'approved')->get();
                    })
                    ->sum('amount');

                $pendingSavings = $user->memberships()
                    ->with('savings')
                    ->get()
                    ->flatMap(function ($membership) {
                        return $membership->savings()->where('status', 'pending')->get();
                    })
                    ->sum('amount');

                $savingsCount = $user->memberships()
                    ->with('savings')
                    ->get()
                    ->flatMap(function ($membership) {
                        return $membership->savings;
                    })
                    ->count();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'approved_savings' => $approvedSavings,
                    'pending_savings' => $pendingSavings,
                    'total_savings' => $approvedSavings + $pendingSavings,
                    'savings_count' => $savingsCount,
                ];
            })
            ->sortByDesc('total_savings')
            ->values();

        // Handle CSV export
        if (request('export') === 'csv') {
            $csv = [];
            $csv[] = ['Member Name', 'Email', 'Phone', 'Approved Savings (UGX)', 'Pending Savings (UGX)', 'Total Savings (UGX)', 'Savings Count'];
            
            foreach ($membersSavings as $member) {
                $csv[] = [
                    $member['name'],
                    $member['email'],
                    $member['phone'],
                    $member['approved_savings'],
                    $member['pending_savings'],
                    $member['total_savings'],
                    $member['savings_count']
                ];
            }
            
            $csvContent = implode("\n", array_map(function($row) {
                return implode(',', array_map(function($field) {
                    return '"' . str_replace('"', '""', $field) . '"';
                }, $row));
            }, $csv));
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="members-savings-' . date('Y-m-d') . '.csv"');
        }

        // Paginate the results - show all members
        $currentPage = request('page', 1);
        $perPage = 20;
        $paginatedMembers = new \Illuminate\Pagination\LengthAwarePaginator(
            $membersSavings->slice(($currentPage - 1) * $perPage, $perPage),
            $membersSavings->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        $totalSavings = $membersSavings->sum(function ($m) { return $m['total_savings']; });
        $activeSavers = $membersSavings->filter(function ($m) { return $m['total_savings'] > 0; })->count();
        $averageSavings = $activeSavers > 0 ? $totalSavings / $activeSavers : 0;

        return view('admin.reports.members-savings', compact(
            'totalMembers',
            'activeSavers',
            'totalSavings',
            'averageSavings',
            'paginatedMembers'
        ));
    }

    /**
     * Get all members with their loans.
     */
    public function membersLoansReport()
    {
        $totalMembers = User::where('role', 'member')->count();

        $membersLoans = User::where('role', 'member')
            ->with(['loans'])
            ->get()
            ->map(function ($user) {
                // Include approved, active, and completed loans
                $loans = $user->loans()
                    ->whereIn('status', ['approved', 'active', 'completed'])
                    ->get();

                $principalAmount = $loans->sum('principal_amount');
                $totalLoan = $loans->sum('total_amount');
                $amountPaid = $loans->sum('amount_paid');
                $outstanding = $totalLoan - $amountPaid;
                $loanCount = $loans->count();

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'principal_amount' => $principalAmount,
                    'total_loan' => $totalLoan,
                    'amount_paid' => $amountPaid,
                    'outstanding' => $outstanding,
                    'loan_count' => $loanCount,
                ];
            })
            ->filter(function ($m) { return $m['loan_count'] > 0; })
            ->sortByDesc('outstanding')
            ->values();

        // Calculate totals from the filtered data
        $totalLoanAmount = $membersLoans->sum(function ($m) { return $m['total_loan']; });
        $totalOutstanding = $membersLoans->sum(function ($m) { return $m['outstanding']; });
        $membersWithLoans = $membersLoans->count();

        // Paginate the results after calculating totals
        $currentPage = request('page', 1);
        $perPage = 20;
        $membersLoans = new \Illuminate\Pagination\Paginator(
            $membersLoans->slice(($currentPage - 1) * $perPage, $perPage),
            $perPage,
            $currentPage,
            ['path' => route('admin.reports.members-loans')]
        );

        return view('admin.reports.members-loans', compact(
            'totalMembers',
            'membersWithLoans',
            'totalLoanAmount',
            'totalOutstanding',
            'membersLoans'
        ));
    }
}
