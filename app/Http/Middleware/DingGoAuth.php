<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DingGoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('dinggo_authenticated') !== true) {
            return redirect()->route('login');
        }

        $response = $next($request);

        $response->headers->set(
            'Cache-Control',
            'no-cache, no-store, must-revalidate, private'
        );

        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}