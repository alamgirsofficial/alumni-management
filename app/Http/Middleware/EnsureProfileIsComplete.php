<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureProfileIsComplete
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // ✅ Skip check for profile completion routes
        if ($request->routeIs('profile.complete.*')) {
            return $next($request);
        }

        // ✅ Check if alumni info exists and required fields are filled
        if (
            !$user->alumniInfo ||
            empty($user->alumniInfo->nid_birth) ||
            empty($user->alumniInfo->passing_year) ||
            empty($user->alumniInfo->batch)
        ) {
            return redirect()
                ->route('profile.complete.form')
                ->with('errorToast', 'You must complete your profile first.');
        }

        return $next($request);
    }
}
