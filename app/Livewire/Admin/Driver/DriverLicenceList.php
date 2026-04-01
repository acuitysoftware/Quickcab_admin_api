<?php

namespace App\Livewire\Admin\Driver;

use DB;
use Livewire\Component;
use App\Models\DrivingLicence;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
class DriverLicenceList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 1,$searchToDate, $driver;
    protected $listeners = ['deleteConfirm', 'changeStatus'];

    public function mount($driver)
    {
        $this->driver = $driver;
        $this->fill($this->driver);
        $this->perPageList = [
            ['value' => 10, 'text' => "10"],
            ['value' => 20, 'text' => "20"],
            ['value' => 50, 'text' => "50"],
            ['value' => 100, 'text' => "100"]
        ];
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
        $this->searchFromDate = "";
        $this->searchToDate = "";
        $this->searchStatus = -1;
    }

    public function render()
    {
        $query = DrivingLicence::with('user')->where('user_id', $this->driver->id);
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%');
            });
        }
        
        if ($this->searchStatus >= 0)
            $query->where('active', $this->searchStatus);

        return view('livewire.admin.driver.driver-licence-list', [
            'licences' => $query
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }

    public function changeStatusConfirm($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to change this status?", 'Yes, Change!', 'changeStatus', ['id' => $id]); 
    }

    public function changeStatus($id)
    {
        $licence = DrivingLicence::find($id);
        $licence->fill(['active' => ($licence->active == 1) ? 0 : 1])->save();
        $msgAction = "Driving license status has been changed successfully";
        $this->showToastr("success",$msgAction, false);
    }
   
}
