<?php

namespace App\Livewire\Admin\CarCategory;
use Str;
use Livewire\Component;
use App\Models\CarCategory;
use App\Models\CarCategoryPrice;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
use Illuminate\Support\Collection;
class CarCategoryCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$car_category, $description, $slider_image;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $timeList=[], $page_title = "Add Car Type";
    protected $listeners = ['deleteConfirmData'];
    public function addMore($data = null)
    {
        if ($data == null) {
            $data = [
                'id' => null,
                'car_category_id' => null,
                'base_price' => null,
                'price_per_km' => null,
                'start_time' => null,
                'end_time' => null,
                'active' => 1,
                'deleted' => false,
            ];
        }
        $this->timeList->add($data);
        //$this->dispatch('section:change', []);
    }

    public function deleteConfirmData($id)
    {
        $item = $this->timeList[$id];
        $item['deleted'] = true;
        $this->timeList[$id] = $item;
    }
    public function deleteData($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to remove this item!", 'Yes, delete!', 'deleteConfirmData', ['id' => $id]);
    }
    public function mount($car_category = null)
    {
        if ($car_category) {
            $this->car_category = $car_category;
            $this->fill($this->car_category);
            $this->isEdit=true;
            $this->page_title = "Edit Car Type";
        }
        else
            $this->car_category=new CarCategory;

        $this->timeList = new Collection();
        $items = CarCategoryPrice::where('car_category_id', $this->car_category->id)->get();

        if (isset($items) &&  count($items)) {
            $this->fill($this->timeList);
            foreach ($items as $item) {
                $this->addMore([
                    'id' => $item->id,
                    'car_category_id' => $item->car_category_id,
                    'base_price' => $item->base_price,
                    'price_per_km' => $item->price_per_km,
                    'start_time' => $item->start_time,
                    'end_time' => $item->end_time,
                    'active' => $item->active,
                    'deleted' => false,
                ]);
            }
        } else {
            $this->addMore();
        }

        $this->cancel_url= route('car-categories.index');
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
                'name' => ['required',Rule::unique('car_categories')],
                'image'=>['required'],
                'slider_image'=>['required'],
                'description'=>['required'],
                'active'=>['required'],
                'timeList.*.base_price'=>['required','numeric'],
                'timeList.*.price_per_km'=>['required','numeric'],
                'timeList.*.start_time'=>['required'],
                'timeList.*.end_time'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'name' => ['required', Rule::unique('car_categories')->ignore($this->car_category->id)],
                'description'=>['required'],
                'image'=>['required'],
                'slider_image'=>['required'],
                'active'=>['required'],
                'timeList.*.base_price'=>['required','numeric'],
                'timeList.*.price_per_km'=>['required','numeric'],
                'timeList.*.start_time'=>['required'],
                'timeList.*.end_time'=>['required'],
            ];
    }
    protected $messages = [
        'timeList.*.base_price.required' => 'This field is required.',
        'timeList.*.base_price.numeric' => 'Base price should be numeric.',
        'timeList.*.price_per_km.required' => 'This field is required.',
        'timeList.*.price_per_km.numeric' => 'Price should be numeric.',
        'timeList.*.start_time.required' => 'This field is required.',
        'timeList.*.end_time.required' => 'This field is required.',
    ];

    public function saveOrUpdate()
    {
        $this->car_category->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/car_category_images',$image);
            $this->image->storeAs('public/imgs/car_category_images',$image);
            $fileName = 'car_category_images/'.$image;
            if(isset($this->car_category->image))
        	{
        		@unlink(storage_path('app/public/' .$this->car_category->image));
        	}
        }
        else{

            $fileName = $this->car_category->image;
        } 
        if(gettype($this->slider_image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->slider_image->getClientOriginalExtension();       
            $this->slider_image->storeAs('public/car_category_images',$image);
            $fileName2 = 'car_category_images/'.$image;
            if(isset($this->car_category->slider_image))
        	{
        		@unlink(storage_path('app/public/' .$this->car_category->slider_image));
        	}
        }
        else{

            $fileName2 = $this->car_category->slider_image;
        } 
        $this->car_category->update([
        	'image' => $fileName,
        	'slider_image' => $fileName2,
        ]);

        if (count($this->timeList) > 0) {
            foreach ($this->timeList as $key => $item) {
                if(empty($item['id']) && isset($item['base_price'])) {
                    $start_date = "2025-01-01";
                    $end_date = "2025-01-01";
                    $start_zone = date('A', strtotime($item['start_time']));
                    $end_zone = date('A', strtotime($item['end_time']));
                    if($start_zone == "PM" && $end_zone == "AM")
                    {
                        $end_date = "2025-01-02";
                    }
                        CarCategoryPrice::create([
                            'car_category_id' => $this->car_category->id,
                            'base_price' => $item['base_price'],
                            'price_per_km' => $item['price_per_km'],
                            'start_time' => $item['start_time'],
                            'end_time' => $item['end_time'],
                            'start_date' => $start_date,
                            'end_date' => $end_date,
                            'active' => $item['active'],
                        ]);
                    
                } else {
                    if (!empty($item['deleted']) && $item['deleted']) {
                        CarCategoryPrice::find($item['id'])->delete();
                    } else {
                        $start_date = "2025-01-01";
                        $end_date = "2025-01-01";
                        $start_zone = date('A', strtotime($item['start_time']));
                        $end_zone = date('A', strtotime($item['end_time']));
                        if($start_zone == "PM" && $end_zone == "AM")
                        {
                            $end_date = "2025-01-02";
                        }
                        if(isset($item['base_price'])) {
                            CarCategoryPrice::where('id', $item['id'])->update([
                                'base_price' => $item['base_price'],
                                'price_per_km' => $item['price_per_km'],
                                'start_time' => $item['start_time'],
                                'end_time' => $item['end_time'],
                                'start_date' => $start_date,
                                'end_date' => $end_date,
                                'active' => $item['active'],
                            ]);
                        
                        }
                    }
                }
            }
        }
        
        $msgAction = 'Car Type was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('car-categories.index');
    }
    public function render()
    {
        return view('livewire.admin.car-category.car-category-create-edit');
    }
}
