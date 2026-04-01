<?php

namespace App\Http\Middleware\me;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //dd(Auth::user());
        if(Auth::user())
        {

            $user = User::role('SUPER-ADMIN')->where('id', Auth::user()->id)->first();
            if ($user) 
            {
                return $next($request);
            }
            else
            {
                return redirect()->route('admin.login')->with('error', 'You do not have access');
                
            }
        }
        else{
            return redirect()->route('admin.login');
        }
    }
}
