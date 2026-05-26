<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralBonus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_id',
        'referral_id',
        'amount',
        'status',
        'awarded_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:0',
        'awarded_at' => 'datetime',
    ];

    /**
     * Get the member who receives the bonus.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    /**
     * Get the referral associated with this bonus.
     */
    public function referral(): BelongsTo
    {
        return $this->belongsTo(Referral::class);
    }

    /**
     * Check if bonus is awarded.
     */
    public function isAwarded(): bool
    {
        return $this->status === 'awarded' && $this->awarded_at !== null;
    }

    /**
     * Award the bonus.
     */
    public function award(): void
    {
        if (!$this->isAwarded()) {
            $this->update([
                'status' => 'awarded',
                'awarded_at' => now(),
            ]);
        }
    }

    /**
     * Cancel the bonus.
     */
    public function cancel(string $reason = null): void
    {
        $this->update([
            'status' => 'cancelled',
            'notes' => $reason,
        ]);
    }
}
