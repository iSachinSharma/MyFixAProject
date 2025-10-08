<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Traits\SellerEmployeePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestPermissionController extends Controller
{
    public function testPermissions()
    {
        $data = [
            'seller_authenticated' => Auth::guard('seller')->check(),
            'employee_authenticated' => Auth::guard('seller_employee')->check(),
            'current_user' => null,
            'permissions' => []
        ];
        
        if (Auth::guard('seller')->check()) {
            $data['current_user'] = Auth::guard('seller')->user();
            $data['permissions'] = SellerEmployeePermission::getCurrentUserPermissions();
        } elseif (Auth::guard('seller_employee')->check()) {
            $employee = Auth::guard('seller_employee')->user();
            $data['current_user'] = $employee;
            $data['permissions'] = SellerEmployeePermission::getCurrentUserPermissions();
            $data['role'] = $employee->role;
            $data['role_permissions'] = $employee->role ? (array) $employee->role->module_access : [];
        }
        
        return response()->json($data);
    }
    
    public function testModulePermission($module)
    {
        $hasPermission = SellerEmployeePermission::hasModulePermission($module);
        return response()->json([
            'module' => $module,
            'has_permission' => $hasPermission,
            'seller_authenticated' => Auth::guard('seller')->check(),
            'employee_authenticated' => Auth::guard('seller_employee')->check(),
        ]);
    }
    
    public function testProduct()
    {
        return response()->json(['message' => 'Product module accessed successfully']);
    }
    
    public function testOrder()
    {
        return response()->json(['message' => 'Order module accessed successfully']);
    }
    
    public function testCoupon()
    {
        return response()->json(['message' => 'Coupon module accessed successfully']);
    }
    
    public function testPos()
    {
        return response()->json(['message' => 'POS module accessed successfully']);
    }
    
    public function debugAuth()
    {
        $data = [
            'seller_authenticated' => Auth::guard('seller')->check(),
            'employee_authenticated' => Auth::guard('seller_employee')->check(),
            'current_user' => null,
            'seller_id' => null,
            'pos_permission' => SellerEmployeePermission::hasModulePermission('pos_management'),
            'all_permissions' => SellerEmployeePermission::getCurrentUserPermissions()
        ];
        
        if (Auth::guard('seller')->check()) {
            $seller = Auth::guard('seller')->user();
            $data['current_user'] = $seller;
            $data['seller_id'] = $seller->id;
            $data['pos_status'] = $seller->pos_status;
        } elseif (Auth::guard('seller_employee')->check()) {
            $employee = Auth::guard('seller_employee')->user();
            $data['current_user'] = $employee;
            $data['seller_id'] = $employee->seller_id;
            $data['role'] = $employee->role ? $employee->role->name : 'No role';
            $data['role_permissions'] = $employee->role ? (array) $employee->role->module_access : [];
        }
        
        return response()->json($data);
    }
}
