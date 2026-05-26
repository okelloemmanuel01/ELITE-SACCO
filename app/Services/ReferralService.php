<?php

namespace App\Services;

use App\Models\User;
use App\Models\Referral;
use App\Models\ReferralBonus;
use Illuminate\Support\Str;

class ReferralService
{
    /**
     * Generate a unique referral code for a user.
     */
    public function generateReferralCode(User $user): string
    {
        do {
            $code = Str::upper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        $user->update(['referral_code' => $code]);
        return $code;
    }

    /**
     * Process referral when user registers with a referral code.
     */
    public function processReferral(User $referee, string $referralCode): ?Referral
    {
        $referrer = User::where('referral_code', $referralCode)->first();

        if (!$referrer || $referrer->id === $referee->id) {
            return null;
        }

        // Check if referral already exists
        if (Referral::where('referee_id', $referee->id)->exists()) {
            return null;
        }

        // Create referral record
        $referral = Referral::create([
            'referrer_id' => $referrer->id,
            'referee_id' => $referee->id,
            'code' => $referralCode,
            'status' => 'pending',
        ]);

        return $referral;
    }

    /**
     * Award bonus when membership is approved.
     */
    public function awardBonusOnApproval(User $user): bool
    {
        // Find if this user was referred
        $referral = Referral::where('referee_id', $user->id)->first();

        if (!$referral) {
            return false;
        }

        // Check if bonus already exists
        if (ReferralBonus::where('referral_id', $referral->id)->exists()) {
            return false;
        }

        // Create bonus record
        $bonus = ReferralBonus::create([
            'member_id' => $referral->referrer_id,
            'referral_id' => $referral->id,
            'amount' => 5000,
            'status' => 'pending',
        ]);

        // Approve referral
        $referral->approve();

        // Award the bonus (add to account balance or savings)
        $this->awardBonus($bonus);

        return true;
    }

    /**
     * Award the bonus to the member (mark as awarded in referral bonuses).
     * Note: Referral bonuses are tracked separately from savings.
     */
    public function awardBonus(ReferralBonus $bonus): void
    {
        // Mark bonus as awarded without creating savings records
        // Referral bonuses should only be tracked in the referral_bonuses table
        $bonus->award();
    }

    /**
     * Get referral statistics for a member.
     */
    public function getReferralStats(User $member): array
    {
        $referrals = $member->referrals()->get();
        $bonuses = $member->referralBonuses()->get();
        $withdrawals = $member->referralWithdrawals()->where('status', 'approved')->get();
        
        $awardedBonuses = $bonuses->where('status', 'awarded')->sum('amount');
        $withdrawnAmount = $withdrawals->sum('amount');
        $availableBalance = $awardedBonuses - $withdrawnAmount;

        return [
            'total_referrals' => $referrals->count(),
            'approved_referrals' => $referrals->where('status', 'approved')->count(),
            'pending_referrals' => $referrals->where('status', 'pending')->count(),
            'rejected_referrals' => $referrals->where('status', 'rejected')->count(),
            'total_bonuses' => $bonuses->sum('amount'),
            'awarded_bonuses' => $awardedBonuses,
            'pending_bonuses' => $bonuses->where('status', 'pending')->sum('amount'),
            'available_balance' => $availableBalance,
            'referral_code' => $member->referral_code,
            'referral_link' => route('register', ['ref' => $member->referral_code]),
        ];
    }

    /**
     * Validate referral code.
     */
    public function validateReferralCode(string $code): bool
    {
        return User::where('referral_code', $code)->exists();
    }

    /**
     * Get referrer details by code.
     */
    public function getReferrerByCode(string $code): ?User
    {
        return User::where('referral_code', $code)->first();
    }
}
