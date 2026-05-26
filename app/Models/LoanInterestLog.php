<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanInterestLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'user_id',
        'date',
        'daily_interest',
        'cumulative_interest',
        'balance',
    ];

    protected $casts = [
        'date' => 'date',
        'daily_interest' => 'decimal:4',
        'cumulative_interest' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    /**
     * Get the loan this interest log belongs to.
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Get the user this log belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
