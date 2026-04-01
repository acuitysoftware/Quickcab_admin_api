<?php

namespace App\Livewire\Admin\Booking;

use DB;
use DateTime;
use Livewire\Component;
use App\Models\Booking;
use App\Models\User;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;
use App\Models\BookingReview;

class CurrentBookingList extends Component
{
    use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    protected $paginationTheme = 'bootstrap';
    public $searchName, $searchFromDate, $searchStatus = -1, $perPage = 10,$searchToDate, $driverList=[],$statusList=[], $searchDriverId;
    protected $listeners = ['deleteConfirm', 'changeStatus'];
    public $user_name,$comment, $rating,$bookingData;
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

        $rides = Booking::whereNull('ride_id')->get();
        foreach($rides as $ride){
            $ride_id = null;
            while (true) {
                $numSeed = "0123456789";
                $shuffled = str_shuffle($numSeed);
                $temp_ride_id  =  substr($shuffled,1,12);
                $ride_id = $temp_ride_id;
                $oldData = Booking::where('ride_id', $ride_id)->count();
                if($oldData == 0)
                {
                    break;
                }
            }
            $ride->update(['ride_id' => $ride_id]);
        }
       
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
        $query = Booking::with('review')->where('status', '!=', 0);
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
        return view('livewire.admin.booking.current-booking-list', [
            'bookings' => $bookings,
        ]);
    }
   
}
