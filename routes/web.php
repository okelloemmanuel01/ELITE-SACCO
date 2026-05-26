<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index']);

Route::middleware(['auth', 'check.suspended'])->group(function () {
    // Profile routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::put('change-password', [ProfileController::class, 'updatePassword'])->name('update-password');
    });

    // Member routes
    Route::middleware(['role:member'])->prefix('member')->name('member.')->group(function () {
        // Dashboard route
        Route::get('dashboard', [MembershipController::class, 'dashboard'])->name('dashboard');

        // Referrals route
        Route::get('referrals', function () {
            $user = Auth::user();
            $stats = app(ReferralService::class)->getReferralStats($user);
            $referrals = $user->referrals()->with('referee', 'bonus')->get();
            return view('member.referrals', compact('stats', 'referrals'));
        })->name('referrals');
        
        Route::post('referrals/withdraw', function () {
            $user = Auth::user();
            request()->validate([
                'mobile_number' => 'required|string|max:15',
                'amount' => 'required|numeric|min:10000'
            ]);
            
            $availableBalance = $user->referralBonuses()->where('status', 'awarded')->sum('amount') - 
                               $user->referralWithdrawals()->where('status', 'approved')->sum('amount');
            
            if (request('amount') > $availableBalance) {
                return back()->with('error', 'Insufficient balance');
            }
            
            $user->referralWithdrawals()->create([
                'amount' => request('amount'),
                'mobile_number' => request('mobile_number'),
                'status' => 'pending'
            ]);
            
            return back()->with('success', 'Withdrawal request submitted successfully');
        })->name('referrals.withdraw');

        // Membership routes
        Route::prefix('membership')->name('membership.')->group(function () {
            Route::get('/', [MembershipController::class, 'show'])->name('show');
            Route::post('/', [MembershipController::class, 'store'])->name('store');
        });

        // Savings routes
        Route::prefix('savings')->name('savings.')->group(function () {
            Route::get('/', [SavingController::class, 'index'])->name('index');
            Route::get('create', [SavingController::class, 'create'])->name('create');
            Route::post('/', [SavingController::class, 'store'])->name('store');
            Route::get('history', [SavingController::class, 'history'])->name('history');
        });

        // Loans routes
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('/', [LoanController::class, 'index'])->name('index');
            Route::get('create', [LoanController::class, 'create'])->name('create');
            Route::post('/', [LoanController::class, 'store'])->name('store');
            Route::get('{loan}', [LoanController::class, 'show'])->name('show');
            Route::put('{loan}/activate', [LoanController::class, 'activate'])->name('activate');
            Route::post('{loan}/repay', [LoanController::class, 'submitRepayment'])->name('repay');
        });
    });

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Membership routes
        Route::prefix('memberships')->name('memberships.')->group(function () {
            Route::get('/', [MembershipController::class, 'index'])->name('index');
            Route::put('{membership}/approve', [MembershipController::class, 'approve'])->name('approve');
            Route::put('{membership}/reject', [MembershipController::class, 'reject'])->name('reject');
        });

        // Savings approval routes
        Route::prefix('savings')->name('savings.')->group(function () {
            Route::get('/', [SavingController::class, 'viewAll'])->name('index');
            Route::put('{saving}/approve', [SavingController::class, 'approve'])->name('approve');
            Route::put('{saving}/reject', [SavingController::class, 'reject'])->name('reject');
        });

        // Loan routes
        Route::prefix('loans')->name('loans.')->group(function () {
            Route::get('pending', [LoanController::class, 'pending'])->name('pending');
            Route::put('{loan}/approve', [LoanController::class, 'approve'])->name('approve');
            Route::put('{loan}/reject', [LoanController::class, 'reject'])->name('reject');
            Route::post('{loan}/record-repayment', [LoanController::class, 'recordRepayment'])->name('record-repayment');
            Route::get('repayments/pending', [LoanController::class, 'pendingRepayments'])->name('pending-repayments');
            Route::put('repayments/{loanRepayment}/approve', [LoanController::class, 'approveRepayment'])->name('approve-repayment');
            Route::put('repayments/{loanRepayment}/reject', [LoanController::class, 'rejectRepayment'])->name('reject-repayment');
        });

        // Analytics routes
        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('savings', [AdminDashboardController::class, 'savingsAnalytics'])->name('savings');
            Route::get('loans', [AdminDashboardController::class, 'loanAnalytics'])->name('loans');
            Route::get('members/{user}', [AdminDashboardController::class, 'memberAnalytics'])->name('member');
        });

        // Reports routes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('members-savings', [AdminDashboardController::class, 'membersSavingsReport'])->name('members-savings');
            Route::get('members-loans', [AdminDashboardController::class, 'membersLoansReport'])->name('members-loans');
        });

        // Referral routes
        Route::prefix('referrals')->name('referrals.')->group(function () {
            Route::get('/', [ReferralController::class, 'index'])->name('index');
            Route::get('bonuses', [ReferralController::class, 'bonuses'])->name('bonuses');
            Route::get('analytics', [ReferralController::class, 'analytics'])->name('analytics');
            Route::get('withdrawals', [ReferralController::class, 'withdrawals'])->name('withdrawals');
            Route::get('{referral}', [ReferralController::class, 'show'])->name('show');
            Route::put('{referral}/approve', [ReferralController::class, 'approve'])->name('approve');
            Route::put('{referral}/reject', [ReferralController::class, 'reject'])->name('reject');
            Route::put('bonus/{bonus}/award', [ReferralController::class, 'awardBonus'])->name('award-bonus');
            Route::put('bonus/{bonus}/cancel', [ReferralController::class, 'cancelBonus'])->name('cancel-bonus');
            Route::put('withdrawal/{withdrawal}/approve', [ReferralController::class, 'approveWithdrawal'])->name('approve-withdrawal');
            Route::put('withdrawal/{withdrawal}/reject', [ReferralController::class, 'rejectWithdrawal'])->name('reject-withdrawal');
        });

        // Members management routes
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/', [MemberController::class, 'index'])->name('index');
            Route::delete('{user}', [MemberController::class, 'destroy'])->name('destroy');
            Route::patch('{user}/status', [MemberController::class, 'updateStatus'])->name('update-status');
        });
    });
});

require __DIR__ . '/auth.php';
