<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isOwner()) {
            $message = 'Akses ditolak. Data modal, harga beli, dan laporan laba hanya dapat diakses oleh Owner.';

            if ($request->expectsJson()) {
                return response()->json(['error' => $message], 403);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
