<?php

namespace App\Livewire\Admin\Cms;

use Livewire\Component;
use App\Models\Cms;
use Livewire\WithPagination;
use App\Livewire\Traits\WithSorting;
use App\Livewire\Traits\AlertMessage;

class CmsList extends Component
{
	use WithPagination;
    use WithSorting;
    use AlertMessage;
    public $perPageList = [];
    public $badgeColors = ['info', 'success', 'brand', 'dark', 'primary', 'warning'];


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
        $cmsQuery = Cms::query();
        if ($this->searchName)
            $cmsQuery->where('page_name', 'like', '%' . $this->searchName . '%');
        if ($this->searchStatus >= 0)
            $cmsQuery->where('active', $this->searchStatus);
        return view('livewire.admin.cms.cms-list', [
            'cms' => $cmsQuery
                ->orderBy($this->sortBy, 'asc')
                ->paginate($this->perPage)
        ]);
    }

   
}
