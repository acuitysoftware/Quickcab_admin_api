<?php

namespace App\View\Components\Layout;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Setting;
class GuestLayout extends Component
{
    public $title,$siteSetting;
    /**
     * Create a new component instance.
     */
    public function __construct($title)
    {
            $this->title=$title;
            $this->siteSetting=Setting::first();
    }

    

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.layout.guest-layout',['siteSetting' => $this->siteSetting]);
    }
}
