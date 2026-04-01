<?php

namespace App\Livewire\Admin\Color;

use Livewire\Component;
use App\Models\Color;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class ColorCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$image,$color, $description, $slider_image;
    public $isEdit=false,$cancel_url;
    public $statusList=[], $page_title = "Add Car Color";
    public function mount($color = null)
    {
        if ($color) {
            $this->color = $color;
            $this->fill($this->color);
            $this->isEdit=true;
            $this->page_title = "Edit Car Color";
        }
        else
            $this->color=new Color;

    
        $this->cancel_url= route('colors.index');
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
                'name' => ['required',Rule::unique('colors')],
                'active'=>['required'],
            ];
        }
        public function validationRuleForUpdate(): array
        {
            return[
                'name' => ['required', Rule::unique('colors')->ignore($this->color->id)],
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->color->fill($this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave()))->save();

        
        $msgAction = 'Car Color was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('colors.index');
    }
    public function render()
    {
        return view('livewire.admin.color.color-create-edit');
    }
}
