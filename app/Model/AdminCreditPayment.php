<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AdminCreditPayment extends Model
{
    protected $fillable = [
        'credit_transaction_id',
        'customer_id',
        'admin_id',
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
        return $this->belongsTo(AdminCreditTransaction::class, 'credit_transaction_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\User::class, 'customer_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function settledBy()
    {
        return $this->belongsTo(Admin::class, 'settled_by');
    }
}
