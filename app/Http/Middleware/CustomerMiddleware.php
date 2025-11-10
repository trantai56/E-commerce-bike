<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Chỉ cho phép user có role = "customer"
        if (auth()->check() && auth()->user()->role === 'customer') {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Bạn không có quyền truy cập.');
    }
}
