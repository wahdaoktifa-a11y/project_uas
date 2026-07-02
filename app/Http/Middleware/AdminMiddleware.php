<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Use get with default false because Session store may not provide a boolean() helper
        if (! $request->session()->get('is_admin', false)) {
            return redirect()->route('admin.login')->with('error', 'Akses admin dibutuhkan.');
        }

        return $next($request);
    }
}
