<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDealerApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $dealer = $user?->dealer;

        if (! $dealer) {
            abort(403, 'No dealer profile found for this account.');
        }

        // Approved dealers get full access; others may only see the pending screen.
        if (! $dealer->isApproved() && ! $request->routeIs('dealer.pending', 'dealer.profile.*', 'logout')) {
            return redirect()->route('dealer.pending');
        }

        return $next($request);
    }
}
