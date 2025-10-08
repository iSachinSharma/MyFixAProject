<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerOnly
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
        // Only allow sellers, not employees
        if (!Auth::guard('seller')->check()) {
            return redirect()->route('seller.dashboard.index')
                ->with('error', 'This section is only accessible to sellers.');
        }

        return $next($request);
    }
}
