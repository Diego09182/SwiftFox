<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || (int) $user->administration !== 5) {
            return redirect()->route('introduction')->with('error', '權限不足，無法進入後台');
        }

        return $next($request);
    }
}
