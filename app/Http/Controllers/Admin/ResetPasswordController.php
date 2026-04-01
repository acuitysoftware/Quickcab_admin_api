<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Mail;
use DB;
use Hash;
use Str;
use Auth;
use Session;
use Validator;
use Carbon\Carbon;
use App\Mail\ForgotPasswordMail;
use App\Livewire\Traits\AlertMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    use AlertMessage;
    public function forgotPassword(Request $request)
    {
        if (Auth::check())
        {
            if (Auth::check() && Auth::user()->user_type == "1")
            {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('admin.login');
        }
        else{
            $data["title"] = "Forgot Password";
            return view('auth.forgot-password', $data);
        }
    }

    public function adminForgotPassword(Request $request)
    {
        
        $request->validate([
            'email' => ['required', 'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix', 'max:255'],
        ]);

        $user = User::where('email', $request->email)->first();
        if(is_null($user))
        {

            $msgAction = 'Email not found! Please try again';
            $this->showToastr("error",$msgAction);
            return redirect()->route('admin.login');
        }

        $token = Str::random(120);
        DB::table('password_reset_tokens')
        ->where('email', $request->email)->delete();

            DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
            
        $url = route('reset_password',['email'=>$user->email, 'token' =>$token]);
        $data['name'] = $user->full_name;
        $data['id'] = $user->id;
        $data['email'] = $user->email;
        $data['url'] = $url;
        Mail::to($user->email)->send(new ForgotPasswordMail($data));
        
        $msgAction = 'Reset mail send. Please check your email';
        $this->showToastr("success",$msgAction);
         return redirect()->route('admin.login');
    }
    
    public function resetPassword(Request $request)
    {
    	$data['title'] ='Reset Password';
    	$userData = DB::table('password_reset_tokens')->where('email', $request->email)->where('token', $request->token)->first();
    	if($userData)
    	{
    		$user = User::where('email', $request->email)->first();
    		
    		$data['user'] = $user;
            
            return view('auth.reset-password', $data);
    	}
    	else
    	{
    		return redirect()->route('admin.login')->with('error', 'Something went wrong');
    	}
    }

    public function resetPasswordSave(Request $request)
	{
		$request->validate([
			'email' => ['required'],
			'password' => ['required', 'min:6','confirmed'],
			'password_confirmation' => ['required', 'min:6'],
		]);
		$user = User::where('email', $request->email)->first();
		if(is_null($user))
		{
			$msgAction = 'User not found! Please try again.';
	        $this->showToastr("success",$msgAction);
		}
		$user->update([
            'password' => Hash::make($request->password),
        ]);
		DB::table('password_reset_tokens')->where('email', $request->email)->delete();
		$msgAction = 'Password changed successfully';
        $this->showToastr("success",$msgAction);
        
        return redirect()->route('admin.login');
	}

    //car: name, model no, capacity, laguage capacity, per kg charge, luguage chrage, addition change, car no, car image
}
