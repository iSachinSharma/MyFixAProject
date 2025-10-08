<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\User;
use App\Model\Seller;
use App\Model\Order;

class SellerCreditTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'customer_id',
        'seller_customer_credit_id',
        'order_id',
        'amount',
        'type',
        'transaction_id',
        'description',
        'balance_before',
        'balance_after'
    ];

    protected $casts = [
        'seller_id' => 'integer',
        'customer_id' => 'integer',
        'seller_customer_credit_id' => 'integer',
        'order_id' => 'integer',
        'amount' => 'float',
        'balance_before' => 'float',
        'balance_after' => 'float',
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

    public function credit()
    {
        return $this->belongsTo(SellerCustomerCredit::class, 'seller_customer_credit_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payments()
    {
        return $this->hasMany(SellerCreditPayment::class, 'credit_transaction_id');
    }

    public function payment()
    {
        return $this->hasOne(SellerCreditPayment::class, 'credit_transaction_id');
    }

    public function scopeBySeller($query, $seller_id)
    {
        return $query->where('seller_id', $seller_id);
    }

    public function scopeByCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
