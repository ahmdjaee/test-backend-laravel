<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'date',
        'amount',
        'method',
        'note'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
