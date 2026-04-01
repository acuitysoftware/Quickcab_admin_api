<?php

namespace App\Livewire\Admin\SubCategory;

use Livewire\Component;
use App\Models\SubCategory;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
class SubCategoryList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    public $badgeColors = ['info', 'success', 'brand', 'dark', 'primary', 'warning'];


    protected $paginationTheme = 'bootstrap';

    public $searchName, $searchPrice, $searchStatus = -1, $perPage = 10;
    protected $listeners = ['deleteConfirm', 'changeStatus'];

    public function mount()
    {
        $this->perPageList = [
            ['value' => 10, 'text' => "10"],
            ['value' => 20, 'text' => "20"],
            ['value' => 50, 'text' => "50"],
            ['value' => 100, 'text' => "100"]
        ];
    }
    public function getRandomColor()
    {
        $arrIndex = array_rand($this->badgeColors);
        return $this->badgeColors[$arrIndex];
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function search()
    {
        $this->resetPage();
    }
    public function resetSearch()
    {
        $this->searchName = "";
        $this->searchPrice = "";
        $this->searchStatus = -1;
    }

    public function render()
    {
        $query = SubCategory::with('car_type');
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%')->orWhereRelation('car_type', 'name', 'like', '%' . $this->searchName . '%');
            });
        }
        
        
        if ($this->searchStatus >= 0)
            $query->where('active', $this->searchStatus);

        return view('livewire.admin.sub-category.sub-category-list', [
            'categories' => $query
                ->orderBy($this->sortBy, "asc")
                ->paginate($this->perPage)
        ]);
    }
    public function deleteConfirm($id)
    {
        $sub_category = SubCategory::withCount('car_models')->find($id);
        if($sub_category->car_models_count == 0){
            $sub_category->delete();
            $msgAction = "Category has been deleted successfully";
            $this->showToastr("success",$msgAction, false);
        }
        else{
            $msgAction = "Please delete related car models";
            $this->showToastr("error",$msgAction, false);
        }
    }
    public function deleteAttempt($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to remove this item!", 'Yes, delete!', 'deleteConfirm', ['id' => $id]); 
    }

    public function changeStatusConfirm($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to change this status?", 'Yes, Change!', 'changeStatus', ['id' => $id]); 
    }

    public function changeStatus($id)
    {
        $sub_category = SubCategory::find($id);
        $sub_category->fill(['active' => ($sub_category->active == 1) ? 0 : 1])->save();
        $msgAction = "Category status has been changed successfully";
        $this->showToastr("success",$msgAction, false);
    }
    
}
