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
use App\Mail\ForgotPasswordEmail;
class ForgotPassword extends Component
{
    use AlertMessage;
    public $email, $password, $remember_me,$siteSetting;
    public function mount() {
        $this->siteSetting=Setting::first();
    }
    public function saveOrUpdate()
    {
        $this->validate([
            'email' => ['required', 'regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix', 'max:255', 'exists:users,email'],
        ]);

        $user = User::where('email', $this->email)->first();
        if(is_null($user))
        {

            $msgAction = 'Email not found! Please try again';
            $this->showToastr("error",$msgAction, false);
        }
        $numSeed = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnoprrstuvwxyz";
        $shuffled = str_shuffle($numSeed);
        $token  =  substr($shuffled,1,120);
        DB::table('password_reset_tokens')
        ->where('email', $this->email)->delete();

            DB::table('password_reset_tokens')->insert([
            'email' => $this->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
            
        $url = route('admin.reset.password',['email'=>$user->email, 'token' =>$token]);
        $data['id'] = $user->id;
        $data['email'] = $user->email;
        $data['url'] = $url;
        Mail::to($user->email)->send(new ForgotPasswordEmail($data));
        
        $msgAction = 'Reset mail send. Please check your email';
        $this->showToastr("success",$msgAction);
         return redirect()->route('admin.login');
    }
    public function render()
    {
        return view('livewire.admin.auth.forgot-password');
    }
}
