<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && ! $request->user()->active) {

            // API request
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your account is inactive'
                ], 403);
            }

            // Web request
            auth()->logout();

            return redirect()->route('inactive');
        }

        return $next($request);
    }
}
?>
