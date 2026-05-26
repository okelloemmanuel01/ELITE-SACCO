<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;

class GenerateLoanInterest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loans:generate-interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate daily interest for active loans';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $activeLoans = Loan::where('status', 'active')->get();

        $count = 0;
        foreach ($activeLoans as $loan) {
            $this->generateInterestForLoan($loan);
            $count++;
        }

        $this->info("Interest generated for {$count} active loans.");
    }

    /**
     * Generate interest for a single loan.
     */
    private function generateInterestForLoan(Loan $loan)
    {
        // This would call the same logic from the LoanController
        // In a real application, you'd move this to a service class
        
        $today = now()->toDateString();
        $existingLog = \App\Models\LoanInterestLog::where('loan_id', $loan->id)
            ->where('date', $today)
            ->exists();

        if ($existingLog) {
            return;
        }

        $previousLog = \App\Models\LoanInterestLog::where('loan_id', $loan->id)
            ->orderBy('date', 'desc')
            ->first();

        $dailyInterestRate = $loan->calculateDailyInterest();
        $dailyInterest = $loan->balance * $dailyInterestRate;

        $cumulativeInterest = ($previousLog ? $previousLog->cumulative_interest : 0) + $dailyInterest;
        $newBalance = $loan->balance + $dailyInterest;

        \App\Models\LoanInterestLog::create([
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'date' => $today,
            'daily_interest' => $dailyInterest,
            'cumulative_interest' => $cumulativeInterest,
            'balance' => $newBalance,
        ]);
    }
}
