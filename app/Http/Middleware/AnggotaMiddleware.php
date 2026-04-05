<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AnggotaMiddleware {
    public function handle(Request $request, Closure $next) {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        if (auth()->user()->role !== 'anggota') {
            return redirect()->route('dashboard');
        }
        return $next($request);
    }
}
