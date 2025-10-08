<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait SellerEmployeePermission
{
    /**
     * Check if current user has permission to access a module
     */
    public static function hasModulePermission($module)
    {
        // If seller is logged in, they have access to everything
        if (Auth::guard('seller')->check()) {
            return true;
        }
        
        // If seller employee is logged in, check their role permissions
        if (Auth::guard('seller_employee')->check()) {
            $employee = Auth::guard('seller_employee')->user();
            if ($employee->role && $employee->role->module_access) {
                $permissions = (array) $employee->role->module_access;
                return in_array($module, $permissions);
            }
        }
        
        return false;
    }
    
    /**
     * Get current user's permissions
     */
    public static function getCurrentUserPermissions()
    {
        // If seller is logged in, return all modules
        if (Auth::guard('seller')->check()) {
            return [
                'pos_management',
                'product_management',
                'order_management',
                'customer_management',
                'promotion_management',
                'reports_analysis',
                'employee_management'
            ];
        }
        
        // If seller employee is logged in, return their role permissions
        if (Auth::guard('seller_employee')->check()) {
            $employee = Auth::guard('seller_employee')->user();
            if ($employee->role && $employee->role->module_access) {
                return (array) $employee->role->module_access;
            }
        }
        
        return [];
    }
    
    /**
     * Check if current user can access employee management
     */
    public static function canManageEmployees()
    {
        // Check if user has employee_management permission
        return self::hasModulePermission('employee_management');
    }
    
    /**
     * Check if current user can access POS system
     */
    public static function canAccessPOS()
    {
        // Check if POS is enabled globally
        $seller_pos = \App\Model\BusinessSetting::where('type','seller_pos')->first()->value;
        if($seller_pos == 0) {
            return false;
        }
        
        // If seller is logged in, check their POS status
        if (Auth::guard('seller')->check()) {
            $seller = Auth::guard('seller')->user();
            return $seller->pos_status == 1;
        }
        
        // If seller employee is logged in, check their POS permission
        if (Auth::guard('seller_employee')->check()) {
            return self::hasModulePermission('pos_management');
        }
        
        return false;
    }
}
