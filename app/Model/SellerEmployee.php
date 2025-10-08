<?php

namespace App\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class SellerEmployee extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'phone', 'email', 'password', 'seller_role_id', 'seller_id',
        'identify_type', 'identify_number', 'identify_image', 'image', 'status'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'identify_image' => 'array',
        'status' => 'boolean'
    ];

    public function role()
    {
        return $this->belongsTo(SellerRole::class, 'seller_role_id');
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'seller_id');
    }
}
