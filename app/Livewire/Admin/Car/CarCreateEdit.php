<?php

namespace App\Livewire\Admin\Car;

use Str;
use Livewire\Component;
use App\Models\Car;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class CarCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$car, $description, $model_no, $seat_capacity, $luggage_capacity,$charge_per_km;
    public $isEdit=false, $luggage_charge, $additional_charge;
    public $statusList=[], $ratingList=[];

    public function mount($car = null)
    {
        if ($car) {
            $this->car = $car;
            $this->fill($this->car);
            $this->isEdit=true;
        }
        else
            $this->car=new Car;

        
        $this->statusList=[
            ['value'=>"", 'text'=> "Select Status"],
            ['value'=>1, 'text'=> "Active"],
            ['value'=>0, 'text'=> "Inactive"]
        ];
    }
    public function validationRuleForSave(): array
    {
        return
            [
                'name' => ['required'],
                'image'=>['required'],
                'model_no'=>['required', Rule::unique('cars')->where(function($query) {
                    $query->where('model_no', '=', $this->model_no);
                })],
                'active'=>['required'],
                'seat_capacity'=>['required','integer'],
                'charge_per_km'=>['required','numeric'],
                'luggage_charge'=>['required','numeric'],
                'additional_charge'=>['nullable','numeric'],
                'luggage_capacity'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'name' => ['required'],
                'model_no'=>['required', Rule::unique('cars')->where(function($query) {
                    $query->where('model_no', '=', $this->model_no);
                })->ignore($this->car->id)],
                'seat_capacity'=>['required','integer'],
                'charge_per_km'=>['required','numeric'],
                'luggage_charge'=>['required','numeric'],
                'additional_charge'=>['nullable','numeric'],
                'luggage_capacity'=>['required'],
                'image'=>['required'],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->car->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/car_images',$image);
            $fileName = 'car_images/'.$image;
            if(isset($this->car->image))
        	{
        		@unlink(storage_path('app/public/' .$this->car->image));
        	}
        }
        else{

            $fileName = $this->car->image;
        } 
        $this->car->update([
        	'image' => $fileName,
        	'slug'=> Str::slug($this->name),
        ]);
        
        $msgAction = 'Car was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('cars.index');
    }
    public function render()
    {
        return view('livewire.admin.car.car-create-edit');
    }
}
