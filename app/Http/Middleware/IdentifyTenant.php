<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Identify tenant by subdomain or session
        $host = $request->getHost();
        $subdomain = explode('.', $host)[0];

        // Skip for main domain or localhost (could be the super admin portal)
        if (!in_array($subdomain, ['www', 'localhost', '127'])) {
            $clinic = \App\Models\Clinic::where('subdomain', $subdomain)->first();

            if ($clinic) {
                session()->put('clinic_id', $clinic->id);
                session()->put('clinic_name', $clinic->name);
            }
        }

        return $next($request);
    }
}
