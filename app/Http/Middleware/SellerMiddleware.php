<?php

namespace App\Http\Middleware;

use Closure;
use App\CPU\Helpers;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Check if user is authenticated as seller
        if (auth('seller')->check() && auth('seller')->user()->status == 'approved') {
            return $next($request);
        }
        
        // Check if user is authenticated as seller employee
        if (auth('seller_employee')->check() && auth('seller_employee')->user()->status == 1) {
            return $next($request);
        }
        
        // Logout both guards if not authenticated
        auth()->guard('seller')->logout();
        auth()->guard('seller_employee')->logout();

        return redirect()->route('seller.auth.login');
    }
}
