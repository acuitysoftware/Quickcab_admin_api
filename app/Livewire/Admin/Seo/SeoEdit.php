<?php

namespace App\Livewire\Admin\Seo;

use Str;
use Image;
use Livewire\Component;
use App\Models\Seo;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class SeoEdit extends Component
{
	use AlertMessage,WithFileUploads;
    public $title,$active=1,$description, $keywords ,$seo,$cancel_url,$page_title="Edit Seo",$name;
    public $isEdit=false;
    public $statusList=[];

    public function mount($seo)
    {
        if ($seo) {
            $this->seo = $seo;
            $this->fill($this->seo);
            $this->isEdit=true;
        }
        else
            $this->seo=new Seo;
        
        $this->statusList=[
            ['value'=>"", 'text'=> "Select Status"],
            ['value'=>1, 'text'=> "Active"],
            ['value'=>0, 'text'=> "Inactive"]
        ];
        $this->cancel_url= route('seos.index');
    }
    public function validationRuleForSave(): array
    {
        return
            [
                'title'=>['required'],
                'description'=>['required'],
                'keywords'=>['required'],
                //'active'=>['required'],
            ];
    }
    

    public function saveOrUpdate()
    {
        $this->seo->fill($this->validate($this->validationRuleForSave()))->save();
        
        $msgAction = 'Seo was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('seos.index');
    }
    public function render()
    {
        return view('livewire.admin.seo.seo-edit');
    }
}
