<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPasswordMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if($user && $user->wajib_ganti_password) {
            // Redirect ganti password menggunakan routeIs
            if (! $request->routeIs('password.edit', 'password.update', 'logout')) {
                return redirect()->route('password.edit')->with('error', 'Silahkan ganti password bawaan anda terlebih dahulu');
            }    
        }

        return $next($request);
    }
}
