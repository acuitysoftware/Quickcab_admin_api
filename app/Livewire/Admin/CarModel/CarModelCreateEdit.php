<?php

namespace App\Livewire\Admin\CarModel;

use Livewire\Component;
use App\Models\CarCategory;
use App\Models\SubCategory;
use App\Models\CarModel;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
use Illuminate\Support\Collection;
class CarModelCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$car_category, $description, $slider_image,$car_category_id, $sub_category_id;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $models=[], $categories=[], $sub_categories =[], $page_title = "Add Car Type";
    protected $listeners = ['deleteConfirmData'];
    public function addMore($data = null)
    {
        if ($data == null) {
            $data = [
                'id' => null,
                'car_category_id' => null,
                'sub_category_id' => null,
                'model_name' => null,
                'description' => null,
                'file_name' => null,
                'image_path' => null,
                'active' => 1,
                'deleted' => false,
            ];
        }
        $this->models->add($data);
        //$this->dispatch('section:change', []);
    }

    public function deleteConfirmData($id)
    {
        $item = $this->models[$id];
        //dd($item);
        if(isset($item['id']))
        {
            $data = CarModel::withCount('cars')->find($item['id']);
            if($data->cars_count == 0)
            {
                $item['deleted'] = true;
                $this->models[$id] = $item;
            }
            else{
                $msgAction = "Delete related cars, then delete it";
                $this->showToastr("error",$msgAction, false);
            }
        }else{

            $item['deleted'] = true;
            $this->models[$id] = $item;
        }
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
            $this->car_category_id=$this->car_category->id;
        }
        else
            $this->car_category=new CarCategory;

        $this->models = new Collection();
        $items = CarModel::where('car_category_id', $this->car_category->id)->get();
        $this->sub_categories = SubCategory::where('car_category_id', $this->car_category->id)->get();

        if (isset($items) &&  count($items)) {
            $this->fill($this->models);
            foreach ($items as $item) {
                $this->addMore([
                    'id' => $item->id,
                    'car_category_id' => $item->car_category_id,
                    'sub_category_id' => $item->sub_category_id,
                    'model_name' => $item->model_name,
                    'description' => $item->description,
                    'file_name' => $item->image,
                    'image_path' => $item->image_path,
                    'active' => $item->active,
                    'deleted' => false,
                ]);
            }
        } else {
            $this->addMore();
        }

        $this->cancel_url= route('car-models.index');
        $this->categories = CarCategory::get();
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
                'car_category_id'=>['required'],
                'models.*.model_name'=>['required','distinct'],
                'models.*.file_name'=>['required'],
                'models.*.description'=>['required'],
                'models.*.sub_category_id'=>['nullable'],
                'models.*.active'=>['required'],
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
                'models.*.model_name'=>['required','numeric'],
                'models.*.file_name'=>['required'],
                'models.*.description'=>['required'],
                'models.*.active'=>['required'],
            ];
    }
    protected $messages = [
        'models.*.model_name.required' => 'This field is required.',
        'models.*.model_name.distinct' => 'This model already added.',
        'models.*.file_name.required' => 'This field is required.',
        'models.*.description.required' => 'This field is required.',
        'models.*.active.required' => 'This field is required.',
    ];

    public function saveOrUpdate()
    {
        $this->validate($this->validationRuleForSave());

        if (count($this->models) > 0) {
            foreach ($this->models as $key => $item) {
                if(empty($item['id']) && isset($item['model_name'])) {
                        if(gettype($item['file_name']) != 'string'){
                            $image = time() . '-' . rand(1000, 9999) . '.' . $item['file_name']->getClientOriginalExtension();       
                            $item['file_name']->storeAs('public/car_model_images',$image);
                            $fileName = 'car_model_images/'.$image;
                            
                        }
                        else{
                
                            $fileName = $item['file_name'];
                        }
                        CarModel::create([
                            'car_category_id' => $this->car_category_id,
                            'model_name' => $item['model_name'],
                            'sub_category_id' => $item['sub_category_id'],
                            'description' => $item['description'],
                            'image' => $fileName,
                            'active' => $item['active'],
                        ]);
                    
                } else {
                    if (!empty($item['deleted']) && $item['deleted']) {
                        CarModel::find($item['id'])->delete();
                    } else {
                        if(gettype($item['file_name']) != 'string'){
                            $image = time() . '-' . rand(1000, 9999) . '.' . $item['file_name']->getClientOriginalExtension();       
                            $item['file_name']->storeAs('public/car_model_images',$image);
                            $fileName = 'car_model_images/'.$image;
                            
                        }
                        else{
                
                            $fileName = $item['file_name'];
                        }
                        
                        if(isset($item['model_name'])) {
                            CarModel::where('id', $item['id'])->update([
                                'model_name' => $item['model_name'],
                                'sub_category_id' => $item['sub_category_id'],
                                'description' => $item['description'],
                                'image' => $fileName,
                                'active' => $item['active'],
                            ]);
                        
                        }
                    }
                }
            }
        }
        
        $msgAction = 'Car Type was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('car-models.index');
    }
    public function render()
    {
        return view('livewire.admin.car-model.car-model-create-edit');
    }
}
