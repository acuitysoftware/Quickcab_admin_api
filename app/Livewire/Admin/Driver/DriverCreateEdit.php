<?php

namespace App\Livewire\Admin\Driver;

use Livewire\Component;
use App\Models\User;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
class DriverCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$driver, $description, $dob,$gender,$email, $phone;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $genderList=[], $page_title = "Add Driver";
    public function mount($driver)
    {
        if ($driver) {
            $this->driver = $driver;
            $this->fill($this->driver);
            $this->isEdit=true;
            $this->page_title = "Edit Driver";
        }
        else
            dd('error');

    
        $this->cancel_url= route('drivers.index');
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
                'phone' => ['required', Rule::unique('users')->ignore($this->driver->id)],
                'dob'=>['nullable'],
                'gender'=>['nullable'],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->driver->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(isset($this->image) && gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/profile_images',$image);
            $fileName = 'profile_images/'.$image;
            if(isset($this->driver->image))
        	{
        		@unlink(storage_path('app/public/' .$this->driver->image));
        	}
        }
        else{

            $fileName = $this->driver->image;
        } 
        
        $this->driver->update([
        	'image' => $fileName,
        ]);
        $msgAction = 'Driver was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('drivers.index');
    }
    public function render()
    {
        return view('livewire.admin.driver.driver-create-edit');
    }
}
