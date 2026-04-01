<?php

namespace App\Http\Middleware\me;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsDriver
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = User::role('DRIVER')->where('id', Auth::user()->id)->first();
        if ($user) 
        {
            return $next($request);
        }
        else
        {
            return response()->json([
                'status' => false,
                'message' => 'You do not have access',
            ]);
        }
    }
}
