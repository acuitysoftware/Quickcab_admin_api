<?php

namespace App\Livewire\Admin\Settings;

use Illuminate\Support\Facades\Auth;
use Str;
use Livewire\Component;
use App\Models\SocialLink;
use App\Models\Setting;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rule;
use App\Livewire\Traits\AlertMessage;
class SettingsEdit extends Component
{
    use AlertMessage,WithFileUploads;
    public $address, $stripe_key, $email, $email_2, $phone,$phone_2, $map, $logo,$setting, $opening_hours, $android_app_link, $ios_app_link, $isEdit=false, $footer_text, $footer_logo,$page_title="Site Setting";
    public $current_active_tab=1;
    public $buffer_time,$waiting_time_cost,$first_trip_discount,$commission_percentage,$user;
    public function changeTab($value)
    {
        $this->current_active_tab = $value;
    }
    public function mount($setting = null)
    {
        if ($setting) {
            $this->setting = $setting;
            $this->fill($this->setting);
            $this->isEdit=true;
        }
        else
            $this->setting=new Setting;


        $this->facebook_link=SocialLink::find(1)->link;
        $this->twitter_link=SocialLink::find(1)->link;
        $this->instagram_link=SocialLink::find(1)->link;
        $this->user = Auth::user();
        
    }
    public $site_title,$copy_right_text,$site_link,$user_app_version,$driver_app_version,$facebook_link, $twitter_link, $instagram_link,$cover_image,$about_text;
    public function saveTab1()
    {
        $data = $this->validate([
            'site_title' => 'required',
            'copy_right_text' => 'required',
            'about_text' => 'required',
            'email' => ['required', Rule::unique('users')->ignore($this->user->id)],
            'phone' => 'required|digits:10',
            'site_link' => 'required',
            'user_app_version' => 'required|numeric|gt:0',
            'driver_app_version' => 'required|numeric|gt:0',
            'buffer_time' => 'required|numeric',
            'waiting_time_cost' => 'required|numeric',
            'first_trip_discount' => 'required|numeric|max:80',
            'commission_percentage' => 'required|numeric|max:80',
            'site_link' => 'required',
        ]);

        if (isset($this->logo) && !is_string($this->logo)) 
        {
            $img = $this->logo;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $img->getClientOriginalExtension();
            $img->storeAs("public/site_settings", $filename);
            $fileName = 'site_settings/'.$filename;
            if(isset($this->setting->logo))
            {
                @unlink(storage_path('app/public/' . $this->setting->logo));
            }
        }
        else{
            $fileName = $this->setting->logo;
        }
        $this->setting->update($data);
        $this->setting->update(['logo' => $fileName]);
        
        $this->user->update(['email' => $this->email]);
        $this->current_active_tab = 2;

    }

    public function saveTab2()
    {
        $data = $this->validate([
           'phone' => 'required|digits:10',
           'phone_2' => 'required|digits:10',
        ]);
        $this->setting->update($data);
        $this->current_active_tab = 3;

    }
    public function saveTab3()
    {
        $data = $this->validate([
            'facebook_link'=>['required'],
            'twitter_link'=>['required'],
            'instagram_link'=>['required'],
        ]);
        SocialLink::updateOrCreate([
            'name' => 'Facebook'
        ],[
            'link' => $this->facebook_link,
        ]);
        SocialLink::updateOrCreate([
            'name' => 'Twitter'
        ],[
            'link' => $this->twitter_link,
        ]);
        SocialLink::updateOrCreate([
            'name' => 'Instagram'
        ],[
            'link' => $this->instagram_link,
        ]);
        $this->current_active_tab = 4;

    }
    public function saveTab4()
    {
        if (isset($this->cover_image) && !is_string($this->cover_image)) 
        {
            $img = $this->cover_image;
            $filename = time() . '-' . rand(1000, 9999) . '.' . $img->getClientOriginalExtension();
            $img->storeAs("public/site_settings", $filename);
            $fileName = 'site_settings/'.$filename;
            if(isset($this->setting->cover_image))
            {
                @unlink(storage_path('app/public/' . $this->setting->cover_image));
            }
        }
        else{
            $fileName = $this->setting->cover_image;
        }
        $this->setting->update(['cover_image' => $fileName]);
        $this->showToastr("success",'Site setting updated successfully');

        return redirect()->route('settings.edit');
    }
    public function render()
    {
        return view('livewire.admin.settings.settings-edit');
    }
}
