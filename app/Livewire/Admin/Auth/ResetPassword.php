<?php

namespace App\Livewire\Admin\Auth;

use DB;
use Mail;
use Livewire\Component;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Traits\AlertMessage;
use Str;
class ResetPassword extends Component
{
    use AlertMessage;
    public $email, $password, $remember_me,$siteSetting, $password_confirmation,$user;
    public function mount($user) {
        $this->user = $user;
        $this->email = $this->user->email;
        $this->siteSetting=Setting::first();
    }
    public function saveOrUpdate()
    {
        $this->validate([
            'email' => ['required', 'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix', 'max:255', 'exists:users,email'],
            'password' => ['required', 'min:6','confirmed'],
			'password_confirmation' => ['required', 'min:6'],
        ]);

        $this->user->update([
            'password' => $this->password,
        ]);
        
        $msgAction = 'Password changed successfully';
        $this->showToastr("success",$msgAction);
         return redirect()->route('admin.login');
    }
    public function render()
    {
        return view('livewire.admin.auth.reset-password');
    }
}
