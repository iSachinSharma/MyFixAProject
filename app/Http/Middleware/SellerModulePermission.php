<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\SellerEmployeePermission;

class SellerModulePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $module
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $module)
    {
        // Debug information
        $hasPermission = SellerEmployeePermission::hasModulePermission($module);
        $sellerAuth = auth('seller')->check();
        $employeeAuth = auth('seller_employee')->check();
        
        // Log the debug information
        Log::info('SellerModulePermission Debug', [
            'module' => $module,
            'has_permission' => $hasPermission,
            'seller_auth' => $sellerAuth,
            'employee_auth' => $employeeAuth,
            'url' => $request->url(),
            'user' => $employeeAuth ? auth('seller_employee')->user()->email : ($sellerAuth ? auth('seller')->user()->email : 'none')
        ]);
        
        if (!$hasPermission) {
            // Redirect to dashboard with error message
            return redirect()->route('seller.dashboard.index')
                ->with('error', 'You do not have permission to access this module.');
        }

        return $next($request);
    }
}
