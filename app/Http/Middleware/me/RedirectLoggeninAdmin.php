<?php

namespace App\Http\Middleware\me;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectLoggeninAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Redirect to the dashboard if the current URL is the login page
            if ($request->is('admin')) {
                $notification = array(
                    'message' => 'You are already logged in',
                    'alert-type' => 'info'
                );
                return redirect()->intended('admin_dashboard')->with($notification);
            }
        }
        return $next($request);
    }
}
