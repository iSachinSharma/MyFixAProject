<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait SellerEmployeeDataFilter
{
    protected function getSellerId()
    {
        if (Auth::guard('seller_employee')->check()) {
            return Auth::guard('seller_employee')->user()->seller_id;
        }
        
        if (Auth::guard('seller')->check()) {
            return Auth::guard('seller')->id();
        }
        
        return null;
    }
    
    protected function filterBySeller($query)
    {
        $sellerId = $this->getSellerId();
        if ($sellerId) {
            $query->where('seller_id', $sellerId);
        }
        return $query;
    }
    
    protected function filterProductsBySeller($query)
    {
        $sellerId = $this->getSellerId();
        if ($sellerId) {
            $query->where('user_id', $sellerId)->where('added_by', 'seller');
        }
        return $query;
    }
    
    protected function filterOrdersBySeller($query)
    {
        $sellerId = $this->getSellerId();
        if ($sellerId) {
            $query->where('seller_id', $sellerId);
        }
        return $query;
    }
}
