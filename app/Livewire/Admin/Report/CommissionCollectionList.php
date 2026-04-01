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
use App\Exports\CommissionCollectionExport;
use Maatwebsite\Excel\Facades\Excel;

class CommissionCollectionList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 10,$searchToDate, $driverList=[],$statusList=[], $searchDriverId,$page_title="Commission Entry:";
    protected $listeners = ['deleteConfirm', 'changeStatus'];
    public $fromDate, $toDate, $driver_id, $total_fare_amount,$total_commission, $paid_amount;
    public function saveOrUpdate()
    {
        $this->validate([
            'paid_amount' => 'required|numeric|gt:0|max:'.$this->total_commission
        ]);
        $pending_amount = ((float)$this->total_commission-(float)$this->paid_amount);
        CommissionCollection::create([
            'driver_id' => $this->driver_id,
            'from_date' => $this->fromDate,
            'to_date' => $this->toDate,
            'total_fare_amount' => $this->total_fare_amount,
            'commission_amount' => $this->total_commission,
            'paid_amount' => $this->paid_amount,
            'pending_amount' => $pending_amount,
            'date' => date('Y-m-d'),
        ]);
        $msgAction = 'Commission paid successfully';
        $this->showToastr("success",$msgAction);

        return redirect()->route('reports.commission.collections.index');
    }
    public function updatedDriverId()
    {
        if($this->fromDate && $this->toDate && $this->driver_id)
        {
            $bookings = Booking::where('driver_id', $this->driver_id)->where('status', 4)->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->count();
            if($bookings >0)
            {
                $this->total_fare_amount = Booking::where('driver_id', $this->driver_id)->where('status', 4)->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->sum('total');
                $this->total_commission = Booking::where('driver_id', $this->driver_id)->where('status', 4)->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->where(DB::raw("DATE(date)"),'>=',date('Y-m-d',strtotime($this->fromDate)))->sum('commission_amount');
            }
            else{
                $this->total_fare_amount =null;
                $this->total_commission =null;
            }
            
        }
        else{

            $this->total_fare_amount =null;
            $this->total_commission =null;
        }
    }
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
        $query = CommissionCollection::with('driver');
        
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
        //dd($query->sum('commission_amount'));
        $total_fare = $query->sum('total_fare_amount');
        $commission = $query->sum('commission_amount');
        return view('livewire.admin.report.commission-collection-list', [
            'collections' => $collections,
            'total_fare' => $total_fare,
            'commission' => $commission,
        ]);
    }

    public function exportData()
    {
        $query = CommissionCollection::with('driver');
        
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

        $reportData = $query->get();
                
                
        if(count($reportData)>0)
        {
            $filename = "Commission-Collection-Report-".date('Y-m-d').".xlsx";
            $data['collections'] = $reportData;
            
            return Excel::download(new CommissionCollectionExport($data), $filename);
        }
        else
        {
            $msgAction = 'Data not found';
            $this->showToastr("error",$msgAction, false);
        }
    }
  
}
