<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    /**
     * Display all members for admin management.
     */
    public function index(Request $request)
    {
        // Only admins can access this
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $query = User::where('role', 'member');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('id_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->withCount(['memberships', 'savings', 'loans'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);

        return view('admin.members.index', compact('members'));
    }

    /**
     * Delete a member.
     */
    public function destroy(User $user)
    {
        // Only admins can delete members
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Prevent deleting admin users
        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'Cannot delete admin users.');
        }

        // Prevent deleting users with active loans
        $activeLoans = $user->loans()->whereIn('status', ['approved', 'active'])->count();
        if ($activeLoans > 0) {
            return redirect()->back()->with('error', 'Cannot delete member with active loans. Please complete or reject all loans first.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "Member '{$userName}' has been deleted successfully.");
    }

    /**
     * Update member status.
     */
    public function updateStatus(Request $request, User $user)
    {
        // Only admins can update member status
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'status' => 'required|in:active,inactive,suspended'
        ]);

        // Prevent changing admin status
        if ($user->isAdmin()) {
            return redirect()->back()->with('error', 'Cannot change admin user status.');
        }

        $user->status = $request->status;
        $user->save();

        return redirect()->back()->with('success', "Member status updated to '{$request->status}' successfully.");
    }
}