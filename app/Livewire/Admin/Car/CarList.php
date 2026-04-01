<?php

namespace App\Livewire\Admin\Car;

use Livewire\Component;
use App\Models\Car;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;

class CarList extends Component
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
        $carQuery = Car::query();
        if ($this->searchName)
        {
            $name = $this->searchName;
            $carQuery->where(function($q) use($name){
                $q->where('name', 'like', '%' . $this->searchName . '%')->orWhere('model_no', 'like', '%' . $this->searchName . '%');
            });
        }
        
        
        if ($this->searchStatus >= 0)
            $carQuery->where('active', $this->searchStatus);

        return view('livewire.admin.car.car-list', [
            'cars' => $carQuery
                ->orderBy($this->sortBy, $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }
    public function deleteConfirm($id)
    {
        Car::destroy($id);
        $msgAction = "Car has been deleted successfully";
        $this->showToastr("success",$msgAction, false);
    }
    public function deleteAttempt($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "You won't be able to recover this car!", 'Yes, delete!', 'deleteConfirm', ['id' => $id]); 
    }

    public function changeStatusConfirm($id)
    {
        $this->showConfirmation("warning", 'Are you sure?', "Do you want to change this status?", 'Yes, Change!', 'changeStatus', ['id' => $id]); 
    }

    public function changeStatus($id)
    {
        $car = Car::find($id);
        $car->fill(['active' => ($car->active == 1) ? 0 : 1])->save();
        $msgAction = "Car status has been changed successfully";
        $this->showToastr("success",$msgAction, false);
    }
}
