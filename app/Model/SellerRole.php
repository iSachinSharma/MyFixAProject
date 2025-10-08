<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SellerRole extends Model
{
    protected $fillable = ['name', 'module_access', 'status'];
    
    protected $casts = [
        'module_access' => 'array',
        'status' => 'boolean'
    ];
    
    public function employees()
    {
        return $this->hasMany(SellerEmployee::class, 'seller_role_id');
    }
}
