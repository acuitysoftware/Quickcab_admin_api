<?php

namespace App\Livewire\Admin\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Traits\AlertMessage;
use Cookie;
class Login extends Component
{
    use AlertMessage;
    public $email, $password, $remember_me,$siteSetting;
    public function mount() {
        $this->siteSetting=Setting::first();
       
        if(Cookie::get('adminPwd'))
        {
            $this->password=Cookie::get('adminPwd');
        }
        if(Cookie::get('adminUser'))
        {
            $this->remember_me=true;
            $this->email=Cookie::get('adminUser');
        }
        
    }
    public function saveOrUpdate()
    {
        $this->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $user = User::where('email', $this->email)
            ->role(['SUPER-ADMIN'])
            ->first();

        if (is_null($user)) {

            $msgAction = "Please enter correct email and password";
            $this->showToastr("error", $msgAction, false);
        }
        else{
            $remember = $this->remember_me;
        if($remember)
        {
            Cookie::queue('adminUser', $this->email, 1440);
            Cookie::queue('adminPwd', $this->password, 1440);
        }
        else{
            $da = Cookie::forget('adminUser');
            Cookie::forget('adminPwd');
            Cookie::queue('adminUser', null, 0);
            Cookie::queue('adminPwd', null, 0);
       }
        // Attempt to log in the user
        if (Auth::attempt(['email' => $user->email, 'password' => $this->password], $remember)) {


            $msgAction = "Logged in successfully";
            $this->showToastr("success", $msgAction, false);
            return redirect()->route('admin.dashboard');
        }

        $msgAction = "Please enter correct email and password";
        $this->showToastr("error", $msgAction, false);
        }


        
    }
    public function render()
    {
        return view('livewire.admin.auth.login');
    }
}
