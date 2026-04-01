<?php

namespace App\Livewire\Admin\Settings;

use Str;
use Hash;
use Auth;
use Livewire\Component;
use App\Models\User;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class ChangePassword extends Component
{
    use AlertMessage,WithFileUploads;
	public $old_password, $password, $password_confirmation, $user,$cancel_url,$page_title="Change Password";

	public function mount()
	{
        $this->cancel_url= route('admin.dashboard');
		$this->user = Auth::user();
	}

	public function saveOrUpdate()
	{
		$this->validate([
            'old_password' => 'required|min:6',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required|min:6',
        ]);
        if (Hash::check($this->old_password, $this->user->password)) {
            $this->user->password = $this->password;
            $this->user->save();


            $msgAction = 'Password Change Successfully';
	        $this->showToastr("success", $msgAction);
	        return redirect()->route('change.password');

        } else {
        	$msgAction = 'Invalid old password';
	        $this->showToastr("error", $msgAction, false);
	 	}       
	}
    public function render()
    {
        return view('livewire.admin.settings.change-password');
    }
}
