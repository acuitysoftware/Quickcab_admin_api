<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Validator;
class SettingsController extends Controller
{
    public function edit()
    {
        $data['title'] = "Settings";
        $data['setting'] = Setting::first();
        return view('admin.settings.settings-edit',$data);
    }

    public function socialLinks()
    {
        $setting = Setting::first();
        return view('admin.settings.social-links-edit',compact('setting'));
    }

    public function socialLinksList()
    {
        return view('admin.settings.social-links-list');
    }
    public function changePassword()
    {
        $data['title'] = "Change Password";
        return view('admin.settings.change-password', $data);
    }
}
