<?php

namespace App\Livewire\Admin\SubCategory;

use Livewire\Component;
use App\Models\CarCategory;
use App\Models\SubCategory;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
class SubCategoryCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$sub_category, $car_category_id, $slider_image,$categories=[],$description;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $page_title = "Add Sub Category";
    public function mount($sub_category = null)
    {
        if ($sub_category) {
            $this->sub_category = $sub_category;
            $this->fill($this->sub_category);
            $this->isEdit=true;
            $this->page_title = "Edit Sub Category";
        }
        else
            $this->sub_category=new SubCategory;

        $this->categories = CarCategory::get();
        $this->cancel_url= route('sub-categories.index');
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
                'name' => ['required',Rule::unique('sub_categories')->where('car_category_id', $this->car_category_id)],
                'image'=>['required'],
                'car_category_id'=>['required'],
                'active'=>['required'],
                'description'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'name' => ['required', Rule::unique('sub_categories')->where('car_category_id', $this->car_category_id)->ignore($this->sub_category->id)],
                'image'=>['required'],
                'car_category_id'=>['required'],
                'active'=>['required'],
                'description'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->sub_category->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/sub_category_images',$image);
            $this->image->storeAs('public/imgs/sub_category_images',$image);
            $fileName = 'sub_category_images/'.$image;
            if(isset($this->sub_category->image))
        	{
        		@unlink(storage_path('app/public/' .$this->sub_category->image));
        	}
        }
        else{

            $fileName = $this->sub_category->image;
        } 
       
        $this->sub_category->update([
        	'image' => $fileName,
        ]);

        $msgAction = 'Sub Category was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('sub-categories.index');
    }
    public function render()
    {
        return view('livewire.admin.sub-category.sub-category-create-edit');
    }
}
