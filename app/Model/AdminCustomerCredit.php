<?php

namespace App\Model;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdminCustomerCredit extends Model
{
    protected $fillable = [
        'customer_id',
        'credit_amount',
        'used_amount',
        'remaining_amount',
        'settled_amount',
        'notes',
        'status',
        'expiry_date',
    ];

    protected $casts = [
        'credit_amount' => 'float',
        'used_amount' => 'float',
        'remaining_amount' => 'float',
        'settled_amount' => 'float',
        'expiry_date' => 'datetime',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(AdminCreditTransaction::class, 'admin_customer_credit_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeByCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    // Helper methods
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function hasRemainingCredit(): bool
    {
        return $this->remaining_amount > 0;
    }

    public function updateRemainingAmount(): void
    {
        $this->remaining_amount = $this->credit_amount - $this->used_amount;
        $this->save();
    }
}
