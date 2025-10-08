<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\User;
use App\Model\Seller;

class SellerCustomerCredit extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'customer_id',
        'credit_amount',
        'used_amount',
        'remaining_amount',
        'settled_amount',
        'notes',
        'status',
        'expiry_date'
    ];

    protected $casts = [
        'seller_id' => 'integer',
        'customer_id' => 'integer',
        'credit_amount' => 'float',
        'used_amount' => 'float',
        'remaining_amount' => 'float',
        'settled_amount' => 'float',
        'expiry_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function transactions()
    {
        return $this->hasMany(SellerCreditTransaction::class, 'seller_customer_credit_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeBySeller($query, $seller_id)
    {
        return $query->where('seller_id', $seller_id);
    }

    public function scopeByCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    public function isExpired()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function hasRemainingCredit()
    {
        return $this->remaining_amount > 0;
    }

    public function updateRemainingAmount()
    {
        $this->remaining_amount = $this->credit_amount - $this->used_amount;
        $this->save();
    }
}
