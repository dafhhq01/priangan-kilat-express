<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeranMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$peranDiizinkan): Response // $equest amil permintaan HTTP yang masuk, $next untuk masuk ke tahap berikutnya, $peran diizinkan untuk cek kata ... atau setelah : di route
    {

        $user = $request->user();

        if (! $user) {
            abort(403, 'Akses Ditolak!');
        }

        // Cek user, pake is_object antisipasi kalo nilai nya object atau string
        $peranUser = is_object($user->peran) ? $user->peran->value : $user->peran;

        // In array untuk cek 2 nilai dengan kembalian boolean
        if (! in_array($peranUser, $peranDiizinkan)) {
            abort(403, 'Akses Ditolak!, Anda tidak memiliki izin untuk halaman ini');
        }

        return $next($request);
    }
}
