<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    protected function redirectTo(Request $request): Response
    {
        if (! $request->expectsJson()) {
            abort(401, 'Unauthenticated.');
        }
    }
}