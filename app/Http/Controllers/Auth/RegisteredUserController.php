<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ReferralService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    protected ReferralService $referralService;

    public function __construct(ReferralService $referralService)
    {
        $this->referralService = $referralService;
    }

    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $referralCode = $request->query('ref');
        $referrerName = null;

        // Validate referral code if provided
        if ($referralCode && $this->referralService->validateReferralCode($referralCode)) {
            $referrer = $this->referralService->getReferrerByCode($referralCode);
            $referrerName = $referrer?->name;
        }

        return view('auth.register', [
            'referralCode' => $referralCode,
            'referrerName' => $referrerName,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'referral_code' => ['required', 'string', 'max:255', 'exists:users,referral_code'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'member',
            'status' => 'inactive',
        ]);

        // Generate unique referral code for new member
        $this->referralService->generateReferralCode($user);

        // Process referral if code provided
        if ($request->referral_code) {
            $this->referralService->processReferral($user, $request->referral_code);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('member.membership.show', absolute: false))
            ->with('success', 'Account created successfully. Please complete your membership registration.');
    }
}
