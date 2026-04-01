<?php

namespace App\Livewire\Admin\Gallery;

use Str;
use Image;
use Livewire\Component;
use App\Models\Gallery;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;

class GalleryCreateEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $name,$active=1,$images=[],$gallery;
    public $isEdit=false;
    public $statusList=[];

    public function mount($gallery = null)
    {
        if ($gallery) {
            $this->gallery = $gallery;
            $this->fill($this->gallery);
            $this->isEdit=true;
        }
        else
            $this->gallery=new Gallery;
        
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
                'images'=>['required'],
                'active'=>['required'],
            ];
    }
    public function validationRuleForUpdate(): array
    {
        return[
                'active'=>['required'],
            ];
    }

    public function saveOrUpdate()
    {
        $this->validate($this->isEdit ? $this->validationRuleForUpdate() : $this->validationRuleForSave());

        foreach($this->images as $img)
        {
            if(gettype($img) != 'string'){
                $image = time() . '-' . rand(1000, 9999) . '.' . $img->getClientOriginalExtension(); 
                
                $img->storeAs('public/gallery_images',$image);
                $fileName = 'gallery_images/'.$image;
                Gallery::create(['image' => $fileName,'active'=> $this->active]);
            }
        
        } 
        
        $msgAction = 'Gallery was '. ($this->isEdit ? 'updated' : 'added') . ' successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('galleries.index');
    }
    public function render()
    {
        return view('livewire.admin.gallery.gallery-create-edit');
    }
}
