<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show user profile.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Show edit profile form.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update profile.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'required|string|unique:users,phone,' . Auth::id(),
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        $user = Auth::user();
        $user->update($request->only(['name', 'email', 'phone', 'address', 'date_of_birth']));

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    /**
     * Show change password form.
     */
    public function changePassword()
    {
        return view('profile.change-password');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return redirect()->route('profile.show')->with('success', 'Password changed successfully.');
    }
}
