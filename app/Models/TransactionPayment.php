<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionPayment extends Model
{
    protected $fillable = [
        'transaction_id',
        'order_number',
        'payer_name',
        'payment_method',
        'amount',
        'paid_amount',
        'change_amount',
        'status',
        'snap_token',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}