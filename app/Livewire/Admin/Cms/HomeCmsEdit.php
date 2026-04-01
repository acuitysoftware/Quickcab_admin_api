<?php

namespace App\Livewire\Admin\Cms;

use Livewire\Component;
use App\Models\Cms;
use Livewire\WithFileUploads;
use App\Livewire\Traits\AlertMessage;

class HomeCmsEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $title,$active,$cms, $description, $description_2, $description_3,$description_4,$title_2, $title_3,$title_4, $image_1, $page_name;
    public $isEdit=false;
    public $statusList=[], $cmsDetails =[];

    public function mount($cms = null)
    {
        if ($cms) {
            $this->cms = $cms;
            $this->fill($this->cms);
            $this->isEdit=true;
        }
        else
            $this->cms=new Cms;


    }
    
    public function validationRuleForUpdate(): array
    {
        return[
                'image_1'=>['required'],
                'description'=>['required'],
                'description_2'=>['required'],
                'description_3'=>['required'],
                'description_4'=>['required'],
                'title_2'=>['required'],
                'title_3'=>['required'],
                'title_4'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->validate($this->validationRuleForUpdate());

        if(isset($this->image_1) && gettype($this->image_1) != 'string'){
            $image = time() . '-' . rand(1000, 9999) . '.' . $this->image_1->getClientOriginalExtension();       
            $this->image_1->storeAs('public/cms_images',$image);
            $fileName = 'cms_images/'.$image;
            if(isset($this->cms->image_1))
            {
                @unlink(storage_path('app/public/' .$this->cms->image_1));
            }
        }
        else{

            $fileName = $this->cms->image_1;
        }
        
        $this->cms->update([
            'description'=> $this->description,
            'description_2'=> $this->description_2,
            'description_3'=> $this->description_3,
            'description_4'=> $this->description_4,
            'title_2'=> $this->title_2,
            'title_3'=> $this->title_3,
            'title_4'=> $this->title_4,
            'image_1'=> $fileName,
            
        ]);
        
        $msgAction = 'Cms was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('cms.index');
    }
    public function render()
    {
        return view('livewire.admin.cms.home-cms-edit');
    }
}
