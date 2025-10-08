<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SellerCreditPayment extends Model
{
    protected $fillable = [
        'credit_transaction_id',
        'seller_id',
        'customer_id',
        'amount',
        'settlement_amount',
        'settlement_method',
        'settlement_reference',
        'settlement_notes',
        'settled_by',
        'settlement_date',
        'payment_method',
        'payment_reference',
        'notes',
        'status',
        'payment_date',
        'received_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'settlement_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'settlement_date' => 'datetime',
    ];

    public function creditTransaction()
    {
        return $this->belongsTo(SellerCreditTransaction::class, 'credit_transaction_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\User::class, 'customer_id');
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }

    public function settledBy()
    {
        return $this->belongsTo(Seller::class, 'settled_by');
    }
}
