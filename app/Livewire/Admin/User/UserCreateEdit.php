<?php

namespace App\Livewire\Admin\User;

use Livewire\Component;
use App\Models\User;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
class UserCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$user, $description, $dob,$gender,$email, $phone;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $genderList=[], $page_title = "Add User";
    public function mount($user)
    {
        if ($user) {
            $this->user = $user;
            $this->fill($this->user);
            $this->isEdit=true;
            $this->page_title = "Edit User";
        }
        else
            dd('error');

    
        $this->cancel_url= route('users.index');
        $this->statusList=[
            ['value'=>"", 'text'=> "Select Status"],
            ['value'=>1, 'text'=> "Active"],
            ['value'=>0, 'text'=> "Inactive"]
        ];
        $this->genderList=[
            ['value'=>"", 'text'=> "Select Gender"],
            ['value'=>"Male", 'text'=> "Male"],
            ['value'=>"Female", 'text'=> "Female"],
        ];
    }
    public function validationRuleForSave(): array
    {
        return
            [
                'name' => ['required'],
                'phone' => ['required',Rule::unique('users')],
                'dob'=>['required'],
                'gender'=>['required'],
                'active'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'name' => ['required'],
                'phone' => ['required', Rule::unique('users')->ignore($this->user->id)],
                'dob'=>['nullable'],
                'gender'=>['nullable'],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->user->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(isset($this->image) && gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/profile_images',$image);
            $fileName = 'profile_images/'.$image;
            if(isset($this->user->image))
        	{
        		@unlink(storage_path('app/public/' .$this->user->image));
        	}
        }
        else{

            $fileName = $this->user->image;
        } 
        
        $this->user->update([
        	'image' => $fileName,
        ]);
        $msgAction = 'User was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('users.index');
    }
    public function render()
    {
        return view('livewire.admin.user.user-create-edit');
    }
}
