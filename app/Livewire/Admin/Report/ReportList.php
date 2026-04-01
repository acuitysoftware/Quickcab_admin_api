<?php

namespace App\Livewire\Admin\Report;

use DB;
use Livewire\Component;
use App\Models\Booking;
use App\Models\User;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
use App\Exports\BookingExport;
use Maatwebsite\Excel\Facades\Excel;
class ReportList extends Component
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
        $query = Booking::with('review')->where('status', 4);
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%');
            });
        }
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
            $query->where('status', $this->searchStatus);

        $bookings = $query->orderBy($this->sortBy, $this->sortDirection)->paginate($this->perPage);
        $total_fare = $query->where('status', 4)->sum('total');
        $total_commission = $query->where('status', 4)->sum('commission_amount');
        return view('livewire.admin.report.report-list', [
            'bookings' => $bookings,
            'total_fare' => $total_fare,
            'total_commission' => $total_commission,
        ]);
    }

    public function exportData()
    {
        $query = Booking::with('review')->where('status', 4);
        if ($this->searchName)
        {
            $name = $this->searchName;
            $query->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%');
            });
        }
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

        $reportData = $query->get();
                
                
        if(count($reportData)>0)
        {
            $filename = "Sales-Report-".date('Y-m-d').".xlsx";
            $data['bookings'] = $reportData;
            
            return Excel::download(new BookingExport($data), $filename);
        }
        else
        {
            $msgAction = 'Data not found';
            $this->showToastr("error",$msgAction, false);
        }
    }
    
}
