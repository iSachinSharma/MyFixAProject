<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerCrossGuardRedirect
{
    /**
     * If a seller or seller_employee is already logged in, redirect to dashboard.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('seller')->check() || Auth::guard('seller_employee')->check()) {
            return redirect()->route('seller.dashboard.index');
        }

        return $next($request);
    }
}


