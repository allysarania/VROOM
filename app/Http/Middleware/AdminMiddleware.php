<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
     public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
    //ini tuh buat validasi, kalau user dia ke dahsboard user
    //kalau admin dia ke dashboard admin, kalau bukan keduanya dia di abort 403
}
