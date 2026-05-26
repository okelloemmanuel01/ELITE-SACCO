<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Retrieve the model for a bound value.
     * This allows route model binding to work with soft-deleted models.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->withTrashed()->where($field ?? $this->getRouteKeyName(), $value)->first();
    }

    protected $fillable = [
        'user_id',
        'membership_id',
        'principal_amount',
        'loan_type',
        'interest_rate',
        'interest_amount',
        'total_amount',
        'start_date',
        'due_date',
        'status',
        'amount_paid',
        'balance',
        'rejection_reason',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'principal_amount' => 'decimal:2',
        'interest_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'balance' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'start_date' => 'date',
        'due_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the user that owns this loan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the membership this loan belongs to.
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    /**
     * Get the admin who approved this loan.
     */
    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get loan repayments for this loan.
     */
    public function repayments(): HasMany
    {
        return $this->hasMany(LoanRepayment::class);
    }

    /**
     * Get interest logs for this loan.
     */
    public function interestLogs(): HasMany
    {
        return $this->hasMany(LoanInterestLog::class);
    }

    /**
     * Check if loan is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if loan is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Calculate daily interest based on loan type.
     */
    public function calculateDailyInterest(): float
    {
        $dailyRate = $this->interest_rate / 100;

        if ($this->loan_type === 'two_week') {
            return $dailyRate / 14; // 10% divided by 14 days
        } else {
            return $dailyRate / 30; // 15% divided by 30 days
        }
    }
}
