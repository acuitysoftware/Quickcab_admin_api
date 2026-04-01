<?php

namespace App\Livewire\Admin\Cms;

use Livewire\Component;
use App\Models\Cms;
use Livewire\WithFileUploads;
use App\Livewire\Traits\AlertMessage;

class ServiceCmsEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $title,$active,$cms, $description, $description_2, $description_3,$image_2,$title_2, $title_3,$title_4, $image_1, $page_name,$page_title="Edit Cms",$cancel_url;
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

            $this->cancel_url= route('cms.index');
    }
    
    public function validationRuleForUpdate(): array
    {
        return[
                'description'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->validate($this->validationRuleForUpdate());

        
        $this->cms->update([
            'description'=> $this->description,
        ]);
        
        $msgAction = 'Cms was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('cms.index');
    }
    public function render()
    {
        return view('livewire.admin.cms.service-cms-edit');
    }
}
