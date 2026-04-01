<?php

namespace App\Livewire\Admin\Driver;
use DB;
use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
class DriverList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 10,$searchToDate;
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
        $query = User::role('DRIVER')->withCount('drivingLicence','car')->withAvg('reviews', 'rating');
        //dd($query->get());
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%')->orWhere('phone', 'like', '%' . $this->searchName . '%')->orWhere('email', 'like', '%' . $this->searchName . '%');
            });
        }
        if($this->searchFromDate)
        {
            $date['form_date'] = $this->searchFromDate;
            $query->where(DB::raw("DATE(joining_date)"),'>=',date('Y-m-d',strtotime($date['form_date'])));
        }
        if($this->searchToDate)
        {
            $date['to_date'] = $this->searchToDate;
            $query->where(DB::raw("DATE(joining_date)"),'<=',date('Y-m-d',strtotime($date['to_date'])));
        }
        
        if ($this->searchStatus >= 0)
            $query->where('active', $this->searchStatus);

        return view('livewire.admin.driver.driver-list', [
            'drivers' => $query
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }
    public function deleteConfirm($id)
    {
        $user = User::with('bookings')->find($id);
        if (count($user->bookings)) {
            foreach ($user->bookings as $booking) {
                $booking->update(['user_id' => null]);
            }
        }
        $user->delete();
        $msgAction = "Driver has been deleted successfully";
        $this->showToastr("success",$msgAction, false);
    }
    public function deleteAttempt($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to remove this driver!", 'Yes, delete!', 'deleteConfirm', ['id' => $id]); 
    }

    public function changeStatusConfirm($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to change this status?", 'Yes, Change!', 'changeStatus', ['id' => $id]); 
    }

    public function changeStatus($id)
    {
        $driver = User::find($id);
        $driver->fill(['active' => ($driver->active == 1) ? 0 : 1])->save();
        $msgAction = "Driver status has been changed successfully";
        $this->showToastr("success",$msgAction, false);
    }
}
