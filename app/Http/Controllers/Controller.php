<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Setting;
use App\Models\SocialLink;
use View;
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct()
    {
        $siteSetting = Setting::first();
        $social_links = SocialLink::where('active', 1)->get();
        View::share('siteSetting', $siteSetting);
        View::share('social_links', $social_links);
    }
}
