<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function adminLoginView(Request $request)
    {
        if (Auth::check())
        {
            if (Auth::check() && Auth::user()->user_type == "1")
            {
                return redirect()->route('admin_dashboard');
            }
            return redirect()->route('home');
        }
        else{

            return view('admin.login');
        }
    }
    public function admin_login(Request $request)
    {
        // Validate the input fields
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        

        // Determine if the input is an email or phone and fetch user
        $user = User::where('email', $request->email)
            ->where('user_type', 1)
            ->first();

        if (!$user) {
           
            return redirect()->route('admin.login')->with("error",'Please enter correct email and password');
        }

       


        $remember = $request->has('remember');
        // Attempt to log in the user
        if (Auth::attempt(['email' => $user->email, 'password' => $request->password], $remember)) {

            
            $notification = array(
                'message' => 'Logged in successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('admin.dashboard')->with("success",'Logged in successfully');
        }

        return redirect()->route('admin.login')->with("error",'Please enter correct email and password');
    }

    public function dashboard()
    {
        $data['title'] = "Dashboard";
        $data['total_user'] = 0;
        $data['total_sales'] = 0;
        $data['total_joiner'] = 0;
        $data['today_room'] = 0;
        
        return view('admin.dashboard', $data);
    }

    public function adminLogout()
    {
        Auth::logout();

        $notification = array(
            'message' => 'Logged out successfully.',
            'alert-type' => 'success'
        );
        return redirect()->route('admin.login')->with("success",'Logged out successfully');
    }
}
