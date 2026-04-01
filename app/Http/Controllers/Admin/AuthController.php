<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CarCategory;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function adminLoginView(Request $request)
    {
        if (Auth::check())
        {
            if (Auth::check() && Auth::user()->hasRole('SUPER-ADMIN'))
            {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('admin.login');
        }
        else{
            $data["title"] = "Login";
            return view('auth.login', $data);
        }
    }
    public function dashboard(Request $request)
    {
        $data["title"] = "Dashboard";
        $data["total_drivers"] = User::role('DRIVER')->count();
        $data["total_users"] = User::role('CLIENT')->count();
        $data["total_rides"] = Booking::where('status','>', 0)->count();
        $data["total_cancelled_rides"] = Booking::whereIn('status',[5,6])->count();
        $data["total_ongoing_rides"] = Booking::where('status',3)->count();
        $data["total_completed_rides"] = Booking::where('status',4)->count();
        $data["total_categories"] = CarCategory::count();
        $data["total_revenue"] = Booking::where('status',4)->sum('commission_amount');
        return view('auth.dashboard', $data);
        
    }

    public function adminLogout (Request $request)
    {
        Auth::logout();
        return redirect()->route('admin.login')->with("success",'Logged out successfully');

    }
    public function email(Request $request)
    {
        $data['title'] = "End Email";
        $data['booking'] = Booking::find(1);
        $data['setting'] = Setting::find(1);
        return view('emails.trip_end_email', $data);

    }
    
}
