<?php

namespace App\Livewire\Admin\Banner;

use Livewire\Component;
use App\Models\Banner;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;

class BannerList extends Component
{
	use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];


    protected $paginationTheme = 'bootstrap';

    public $searchName, $searchStatus = -1, $perPage = 10;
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
        $this->searchStatus = -1;
    }

    public function render()
    {
        $bannerQuery = Banner::query();
        if ($this->searchName)
            $bannerQuery->where('page_name', 'like', '%' . $this->searchName . '%');
        if ($this->searchStatus >= 0)
            $bannerQuery->where('active', $this->searchStatus);
        return view('livewire.admin.banner.banner-list', [
            'banners' => $bannerQuery
                ->orderBy($this->sortBy, 'asc')
                ->paginate($this->perPage)
        ]);
    }
    public function deleteConfirm($id)
    {
        $data = Banner::find($id);
        if(isset($data->banner))
        {
            @unlink(storage_path('app/public/' .$data->banner));
        }
        $data->delete();
        $msgAction = "Banner has been deleted successfully";
        $this->showToastr("success",$msgAction, false);
    }
    public function deleteAttempt($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "You won't be able to recover this Banner!", 'Yes, delete!', 'deleteConfirm', ['id' => $id]); 
    }

    public function changeStatusConfirm($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to change this status?", 'Yes, Change!', 'changeStatus', ['id' => $id]); 
    }

    public function changeStatus($id)
    {
        $banner = Banner::find($id);
        $banner->fill(['active' => ($banner->active == 1) ? 0 : 1])->save();
        
        $msgAction = "Banner has been status successfully";
        $this->showToastr("success",$msgAction, false);
    }
    
}
