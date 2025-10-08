<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CreditSalesPayment extends Model
{
    protected $fillable = [
        'order_id',
        'customer_id',
        'admin_id',
        'seller_id',
        'order_amount',
        'payment_amount',
        'remaining_amount',
        'payment_method',
        'payment_reference',
        'payment_notes',
        'status',
        'payment_date'
    ];

    protected $casts = [
        'order_amount' => 'decimal:2',
        'payment_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(\App\User::class, 'customer_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    // Scopes
    public function scopeByOrder($query, $order_id)
    {
        return $query->where('order_id', $order_id);
    }

    public function scopeByCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    public function scopeByAdmin($query, $admin_id)
    {
        return $query->where('admin_id', $admin_id);
    }

    public function scopeBySeller($query, $seller_id)
    {
        return $query->where('seller_id', $seller_id);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Helper methods
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isPartial()
    {
        return $this->status === 'partial';
    }

    public function getTotalPaidAmount()
    {
        return $this->order_amount - $this->remaining_amount;
    }

    public function getPaymentPercentage()
    {
        if ($this->order_amount > 0) {
            return round(($this->getTotalPaidAmount() / $this->order_amount) * 100, 2);
        }
        return 0;
    }
}
