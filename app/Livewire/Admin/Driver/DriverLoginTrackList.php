<?php

namespace App\Livewire\Admin\Driver;

use DB;
use Livewire\Component;
use App\Models\User;
use App\Models\DriverLastLocation;
use App\Models\DriverLocationTrack;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;

class DriverLoginTrackList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 10,$searchToDate, $driverList=[],$statusList=[], $searchDriverId;
    protected $listeners = ['deleteConfirm', 'changeStatus'];

    public function mount()
    {
        $this->perPageList = [
            ['value' => 10, 'text' => "10"],
            ['value' => 20, 'text' => "20"],
            ['value' => 50, 'text' => "50"],
            ['value' => 100, 'text' => "100"]
        ];
        $this->driverList = User::role('DRIVER')->get();
        $this->statusList = [
            ['value' => -1, 'text' => "Select Status"],
            ['value' => 1, 'text' => "Online"],
            ['value' => 0, 'text' => "Offline"],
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
        $query = DriverLastLocation::with('driver.car');
        //dd( $query->get());
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%');
            });
        }
        if ($this->searchDriverId)
        {
            $query->driver($this->searchDriverId);
        }
        if($this->searchFromDate)
        {
            $date['form_date'] = $this->searchFromDate;
            $query->where(DB::raw("DATE(date_time)"),'>=',date('Y-m-d',strtotime($date['form_date'])));
        }
        if($this->searchToDate)
        {
            $date['to_date'] = $this->searchToDate;
            $query->where(DB::raw("DATE(date_time)"),'<=',date('Y-m-d',strtotime($date['to_date'])));
        }
        
        if ($this->searchStatus >= 0)
            $query->where('status', $this->searchStatus);
        $drivers = $query
        ->orderBy('date_time', $this->sortDirection)
        ->paginate($this->perPage);
        return view('livewire.admin.driver.driver-login-track-list', [
            'drivers' => $drivers
        ]);
    }
    
}
