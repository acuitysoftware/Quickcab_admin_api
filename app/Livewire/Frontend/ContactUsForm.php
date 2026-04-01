<?php

namespace App\Livewire\Frontend;
use Mail;
use Livewire\Component;
use App\Models\Setting;
use App\Mail\ContactMailSendToUser;
use App\Mail\ContactMailSendToAdmin;
use App\Rules\Captcha;
class ContactUsForm extends Component
{
    public $name, $email, $phone, $message,$captcha; 
    public function contactForm()
    {
        $data = $this->validate([
            'name' =>'required',
            'email' =>'required|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix',
            'phone' =>'required',
            'message' =>'required',
            'captcha' =>['required',new Captcha()],
        ],['captcha.required' => 'This captcha field is required']);

        $admin = Setting::first();
        
        Mail::to($admin->email)->send(new ContactMailSendToAdmin($data));
                
        
        $mail_data  = [
            'email' => $this->email,
            'msg' => "Thank You for your email. We will contact soon.",
        ];
        Mail::to($this->email)->send(new ContactMailSendToUser($mail_data));

        return redirect()->route('contact.us')->with('success', 'Mail Send Successfully');

    }
    public function render()
    {
        return view('livewire.frontend.contact-us-form');
    }
}
