<?php

namespace App\Livewire\Frontend;

use Mail;
use Livewire\Component;
use App\Models\User;
use App\Models\AccountDelete;
use App\Mail\ContactMailSendToUser;
use App\Rules\Captcha;
use App\Livewire\Traits\AlertMessage;
class DeleteAccountForm extends Component
{
    use AlertMessage;
    public $name, $email, $phone, $message,$captcha; 
    public function save()
    {
        $data = $this->validate([
            'name' =>'required',
            'email' =>'required|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix',
            'phone' =>'required',
        ]);
                
        $user = User::where(['email' => $this->email, 'phone' => $this->phone])->first();
        if($user){
            AccountDelete::create([
                'email' => $this->email, 
                'name' => $this->name,
                'phone' => $this->phone,
                'date' => date('Y-m-d'),
            ]);
            $mail_data  = [
                'email' => $this->email,
                'msg' => "Your Account Delete Request Received.",
            ];
            /* if($this->email)
                Mail::to($this->email)->send(new ContactMailSendToUser($mail_data)); */
    
            return redirect()->route('delete.account')->with('success', 'Request Send Successfully');
        }
        else{
            $this->showToastr("error","Account Not Found", false);
        }

    }
    public function render()
    {
        return view('livewire.frontend.delete-account-form');
    }
}
