<?php

namespace App\Livewire\Admin\Cms;

use Livewire\Component;
use App\Models\Cms;
use Livewire\WithFileUploads;
use App\Livewire\Traits\AlertMessage;

class CmsEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $title,$active,$cms, $description, $description_2, $page_name, $image_1,$page_title="Edit Cms";
    public $isEdit=false;
    public $statusList=[], $cmsDetails =[],$cancel_url;

    public function mount($cms = null)
    {
        if ($cms) {
            $this->cms = $cms;
            $this->fill($this->cms);
            $this->isEdit=true;
        }
        else
            $this->cms=new Cms;

            $this->cancel_url= route('cms.index');
    }
    
    public function validationRuleForUpdate(): array
    {
        return[
                'description'=>['required'],
                'description_2'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->validate($this->validationRuleForUpdate());

      
        
        $this->cms->update([
            'description'=> $this->description,
            'description_2'=> $this->description_2,
            
        ]);
        
        $msgAction = 'Cms was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('cms.index');
    }
    public function render()
    {
        return view('livewire.admin.cms.cms-edit');
    }
}
