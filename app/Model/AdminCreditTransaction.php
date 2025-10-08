<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminCreditTransaction extends Model
{
    protected $fillable = [
        'customer_id',
        'admin_customer_credit_id',
        'order_id',
        'amount',
        'type',
        'transaction_id',
        'description',
        'balance_before',
        'balance_after',
    ];

    protected $casts = [
        'amount' => 'float',
        'balance_before' => 'float',
        'balance_after' => 'float',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(\App\User::class, 'customer_id');
    }

    public function credit(): BelongsTo
    {
        return $this->belongsTo(AdminCustomerCredit::class, 'admin_customer_credit_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(AdminCreditPayment::class, 'credit_transaction_id');
    }

    public function payments()
    {
        return $this->hasMany(AdminCreditPayment::class, 'credit_transaction_id');
    }

    // Scopes
    public function scopeByCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
