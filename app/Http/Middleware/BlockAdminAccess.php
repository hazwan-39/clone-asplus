<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle($request, Closure $next)
    {
        // dd('Inside Middleware');
        // Check if the user is authenticated
        if (auth()->check()) {
            // Check if the authenticated user has the "Admin" role
            if (auth()->user()->is_admin) {
                // Allow the request to proceed for admin users
                return $next($request);
            }
        }

        // If not an admin or not authenticated, you can redirect or show an error message.
        // For example, you can redirect to the home page or display an error response.

        // Example: Redirect to the home page
        return redirect('/')->with('error', 'Access to this route is blocked.');

        // Example: Return a JSON error response
        // return response()->json(['error' => 'Access to this route is blocked.'], 403);
    }
}
