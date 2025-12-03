<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $guarded = [];
    
    /**
     * Get the marketing that owns the Transaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function marketing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marketing_id', 'id');
    }

    /**
     * Get all of the payments for the Transaction
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function totalPaid()
    {
        return $this->payments()->sum('amount');
    }

    public function remainingDebt()
    {
        return $this->grand_total - $this->totalPaid();
    }

    public function isPaidOff()
    {
        return $this->remainingDebt() <= 0;
    }
}
