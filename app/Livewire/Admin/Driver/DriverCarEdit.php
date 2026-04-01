<?php

namespace App\Livewire\Admin\Driver;

use Livewire\Component;
use App\Models\User;
use App\Models\CarCategory;
use App\Models\CarModel;
use App\Models\Color;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class DriverCarEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $registration_no,$active=1,$image,$driver, $car_category_id, $certificate_front_image,$certificate_back_image,$car_model_id, $color_id, $car,$registration_date,$manufacturing_date,$fuel_type;
    public $isEdit=false,$cancel_url;
    public $categories=[], $car_models=[],$colors=[];
    public $statusList=[], $fuelList=[], $page_title = "Add Driver Car";
    public function updatedCarCategoryId($id)
    {
        $this->car_models = CarModel::where('car_category_id', $id)->where('active', 1)->get();
        $this->car_model_id = "";

    }
    public function mount($driver,$car)
    {
        if ($driver) {
            $this->driver = $driver;
            $this->car = $car;
            //$this->fill($this->driver);
            $this->fill($this->car);
            $this->isEdit=true;
            $this->page_title = "Edit Driver Car";
            $this->car_models = CarModel::where('car_category_id', $this->car->car_category_id)->where('active', 1)->get();
        }
        else
            dd('error');

            $this->categories = CarCategory::get();
            $this->colors = Color::where('active', 1)->get();
        $this->cancel_url= route('drivers.index');
        $this->statusList=[
            ['value'=>"", 'text'=> "Select Status"],
            ['value'=>1, 'text'=> "Active"],
            ['value'=>0, 'text'=> "Inactive"]
        ];
        $this->fuelList=[
            ['value'=>"", 'text'=> "Select Fuel Type"],
            ['value'=>"1", 'text'=> "Petrol"],
            ['value'=>"2", 'text'=> "Diesel"],
        ];
    }
    public function validationRuleForSave(): array
    {
        return
            [
                'phone' => ['required',Rule::unique('users')],
                'certificate_front_image'=>['required'],
                'certificate_back_image'=>['required'],
                'active'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'registration_no' => ['required', Rule::unique('cars')->ignore($this->car->id)],
                'car_category_id'=>['required'],
                'car_model_id'=>['required'],
                'color_id'=>['required'],
                'registration_date'=>['required'],
                'manufacturing_date'=>['required'],
                'fuel_type'=>['required'],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->car->fill($this->validate($this->validationRuleForUpdate()))->save();

        if(isset($this->certificate_front_image) && gettype($this->certificate_front_image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->certificate_front_image->getClientOriginalExtension();       
            $this->certificate_front_image->storeAs('public/car_certificate_images',$image);
            $fileName = 'car_certificate_images/'.$image;
            if(isset($this->car->certificate_front_image))
        	{
        		@unlink(storage_path('app/public/' .$this->car->certificate_front_image));
        	}
        }
        else{

            $fileName = $this->car->certificate_front_image;
        } 
        if(isset($this->certificate_back_image) && gettype($this->certificate_back_image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->certificate_back_image->getClientOriginalExtension();       
            $this->certificate_back_image->storeAs('public/car_certificate_images',$image);
            $fileName2 = 'car_certificate_images/'.$image;
            if(isset($this->car->certificate_back_image))
        	{
        		@unlink(storage_path('app/public/' .$this->car->certificate_back_image));
        	}
        }
        else{

            $fileName2 = $this->car->certificate_back_image;
        } 
        
        $this->car->update([
        	'certificate_front_image' => $fileName,
        	'certificate_back_image' => $fileName2,
        ]);
        $msgAction = 'Car was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('drivers.cars.index',['driver'=> $this->driver->id]);
    }
    public function render()
    {
        return view('livewire.admin.driver.driver-car-edit');
    }
}
