<?php

namespace App\View\Components\Includes;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Setting;
class AdminSideMenu extends Component
{
    
    public $title,$siteSetting;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
            $this->siteSetting = Setting::first();
    }


    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.includes.admin-side-menu');
    }
}
