<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;
use App\Models\Saving;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index(): View
    {
        // Get statistics for the dashboard
        $totalMembers = User::where('role', 'member')->count();
        $totalSavings = Saving::where('status', 'approved')->sum('amount');
        $totalLoans = Loan::where('status', 'active')->sum('principal_amount');

        return view('home', [
            'totalMembers' => $totalMembers,
            'totalSavings' => $totalSavings,
            'totalLoans' => $totalLoans,
        ]);
    }
}
