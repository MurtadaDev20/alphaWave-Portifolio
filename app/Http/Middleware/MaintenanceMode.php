<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    /** Applies the "وضع الصيانة" toggle from the admin settings; panel users keep full access. */
    public function handle(Request $request, Closure $next): Response
    {
        if (! setting('maintenance_enabled', false) || $request->user() || $request->is('admin*', 'livewire*')) {
            return $next($request);
        }

        return response()->view('maintenance', ['message' => setting('maintenance_message')], 503, ['Retry-After' => 3600]);
    }
}
