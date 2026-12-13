<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchSelected
{
    /**
     * Records are always created inside a branch.
     * Super admin in "All Branches" mode must pick a branch from the header first.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->currentBranchId()) {
            $message = 'Please select a branch from the header before adding records.';

            return $request->expectsJson()
                ? response()->json(['status' => false, 'message' => $message], 422)
                : redirect()->back()->withErrors(['branch' => $message]);
        }

        return $next($request);
    }
}
