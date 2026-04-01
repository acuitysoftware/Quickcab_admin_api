<?php

namespace App\Livewire\Admin\Driver;

use Livewire\Component;
use App\Models\User;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class DriverLicenceEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $licence_no,$active=1,$image,$driver, $description, $licence_front_image,$licence_back_image,$email, $phone, $driving_licence;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $genderList=[], $page_title = "Add Driving License";
    public function mount($driver,$licence)
    {
        if ($driver) {
            $this->driver = $driver;
            $this->driving_licence = $licence;
            //$this->fill($this->driver);
            $this->fill($this->driving_licence);
            $this->isEdit=true;
            $this->page_title = "Edit Driving License";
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
                'phone' => ['required',Rule::unique('users')],
                'licence_front_image'=>['required'],
                'licence_back_image'=>['required'],
                'active'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'licence_no' => ['required', Rule::unique('driving_licences')->ignore($this->driving_licence->id)],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->validate($this->validationRuleForUpdate());

        if(isset($this->licence_front_image) && gettype($this->licence_front_image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->licence_front_image->getClientOriginalExtension();       
            $this->licence_front_image->storeAs('public/licence_images',$image);
            $fileName = 'licence_images/'.$image;
            if(isset($this->driving_licence->licence_front_image))
        	{
        		@unlink(storage_path('app/public/' .$this->driving_licence->licence_front_image));
        	}
        }
        else{

            $fileName = $this->driving_licence->licence_front_image;
        } 
        if(isset($this->licence_back_image) && gettype($this->licence_back_image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->licence_back_image->getClientOriginalExtension();       
            $this->licence_back_image->storeAs('public/licence_images',$image);
            $fileName2 = 'licence_images/'.$image;
            if(isset($this->driving_licence->licence_back_image))
        	{
        		@unlink(storage_path('app/public/' .$this->driving_licence->licence_back_image));
        	}
        }
        else{

            $fileName2 = $this->driving_licence->licence_back_image;
        } 
        
        $this->driving_licence->update([
        	'licence_no' => $this->licence_no,
        	'active' => $this->active,
        	'licence_front_image' => $fileName,
        	'licence_back_image' => $fileName2,
        ]);
        $msgAction = 'Driving license was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('drivers.licence.index',['driver'=> $this->driver->id]);
    }
    public function render()
    {
        return view('livewire.admin.driver.driver-licence-edit');
    }
}
