<?php

namespace App\Livewire\Admin\Testimonial;

use Str;
use Livewire\Component;
use App\Models\Testimonial;
use App\Models\Category;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class TestimonialCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$testimonial, $description, $rating, $date, $time,$status=[],$cancel_url,$page_title="Add Testimonial";
    public $isEdit=false;
    public $statusList=[], $categories=[], $category_id;

    public function mount($testimonial = null)
    {
        if ($testimonial) {
            $this->testimonial = $testimonial;
            $this->fill($this->testimonial);
            $this->isEdit=true;
            $this->page_title="Edit Testimonial";
        }
        else
            $this->testimonial=new Testimonial;

        $this->cancel_url= route('testimonials.index');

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
                'name' => ['required', Rule::unique('testimonials')],
                'image'=>['required'],
                'description'=>['required'],
                'active'=>['required'],
            ];
    }
    public function validationRuleForUpdate(): array
    {
        return[
                'name' => ['required',  Rule::unique('testimonials')->ignore($this->testimonial->id)],
                'image'=>['required'],
                'description'=>['required'],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->testimonial->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        if(gettype($this->image) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image->getClientOriginalExtension();       
            $this->image->storeAs('public/testimonial_images',$image);
            $fileName = 'testimonial_images/'.$image;
            if(isset($this->testimonial->image))
        	{
        		@unlink(storage_path('app/public/' .$this->testimonial->image));
        	}
        }
        else{

            $fileName = $this->testimonial->image;
        } 
        $this->testimonial->update([
        	'image' => $fileName,
        	'slug'=> Str::slug($this->name),
        ]);
        
        $msgAction = 'Testimonial was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('testimonials.index');
    }
    public function render()
    {
        return view('livewire.admin.testimonial.testimonial-create-edit');
    }
}
