<?php

namespace App\Livewire\Admin\Report;

use DB;
use Livewire\Component;
use App\Models\Booking;
use App\Models\CommissionCollection;
use App\Models\User;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
class PendingCommissionList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 10,$searchToDate, $driverList=[],$statusList=[], $searchDriverId,$page_title="Commission Entry:";
    protected $listeners = ['deleteConfirm', 'changeStatus'];
    
    public function mount()
    {
        $this->driverList = User::role('DRIVER')->withCount('bookings')->having('bookings_count','>', 0)->get();
        $this->perPageList = [
            ['value' => 10, 'text' => "10"],
            ['value' => 20, 'text' => "20"],
            ['value' => 50, 'text' => "50"],
            ['value' => 100, 'text' => "100"]
        ];
        $this->statusList = [
            ['value' => -1, 'text' => "Select Status"],
            ['value' => 1, 'text' => "New Trip Request"],
            ['value' => 2, 'text' => "Acceppted Trip"],
            ['value' => 3, 'text' => "On Trip"],
            ['value' => 4, 'text' => "Completed Trip"],
            ['value' => 5, 'text' => "Cancelled by User"],
            ['value' => 6, 'text' => "Refused Driver"],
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
        $query = CommissionCollection::selectRaw('*, sum(pending_amount) as total_pending_amount')->with('driver')->groupBy('driver_id');
        if ($this->searchDriverId)
        {
            $query->where('driver_id',  $this->searchDriverId);
        }
        if($this->searchFromDate)
        {
            $date['form_date'] = $this->searchFromDate;
            $query->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($date['form_date'])));
        }
        if($this->searchToDate)
        {
            $date['to_date'] = $this->searchToDate;
            $query->where(DB::raw("DATE(date)"),'<=',date('Y-m-d',strtotime($date['to_date'])));
        }
        
        if ($this->searchStatus >= 0)
            $query->where('active', $this->searchStatus);

        $collections = $query->orderBy($this->sortBy, $this->sortDirection)->paginate($this->perPage);
        return view('livewire.admin.report.pending-commission-list', [
            'collections' => $collections,
        ]);
    }

  
}
