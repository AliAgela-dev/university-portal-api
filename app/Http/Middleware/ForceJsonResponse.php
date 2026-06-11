<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Force every API request to be treated as wanting JSON.
 *
 * This guarantees that validation errors (422), "not found" (404) and any
 * other framework exceptions are rendered as JSON — even when the client
 * (e.g. a fetch() call that forgot the Accept header) didn't ask for it.
 */
class ForceJsonResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
