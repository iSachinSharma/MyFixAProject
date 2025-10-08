<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerEmployeeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('seller_employee')->check()) {
            $employee = Auth::guard('seller_employee')->user();
            
            // Add seller_id to the request for data filtering
            $request->merge(['seller_id' => $employee->seller_id]);
            
            return $next($request);
        }

        return redirect()->route('seller.auth.employee.login');
    }
}
