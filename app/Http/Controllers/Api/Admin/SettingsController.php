<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
/**
 * @group  Admin Site Settings Management
 *
 * APIs for managing basic auth functionality
 */
class SettingsController extends Controller
{
    /** 
    * @authenticated
    * @response  {
        "status": true,
        "message": "Site Settings",
        "data": {
            "id": 1,
            "logo": null,
            "footer_logo": null,
            "email": "admin@gmail.com",
            "email_2": null,
            "phone": null,
            "phone_2": null,
            "contact_for_sms": null,
            "company_name": null,
            "header_text": null,
            "footer_text": null,
            "address": null,
            "about_text": null,
            "map": null,
            "opening_hours": null,
            "google_api_key": null,
            "site_title": null,
            "site_link": null,
            "copy_right_text": null,
            "cover_image": null,
            "user_app_version": null,
            "driver_app_version": null,
            "maximum_distance": null,
            "waiting_time_cost": null,
            "first_trip_discount": null,
            "return_trip_discount": null,
            "promotional_discount": null,
            "commission_percentage": null,
            "buffer_time": null,
            "is_sms_enabled": 0,
            "created_at": "2024-10-23T10:43:41.000000Z",
            "updated_at": "2024-10-23T10:43:41.000000Z",
            "logo_path": null,
            "cover_image_path": null
        },
        "social_links": []
    }
    */
    public function index()
    {
        $setting = Setting::first();
        $links = SocialLink::all();

        return response()->json([
            'status' => true,
            'message' => 'Site Settings',
            'data' => $setting,
            'social_links' => $links,
        ]);
    }

    /** 
    * @authenticated
    * @bodyParam email string required Example: admin@gmail.com
    * @bodyParam phone string required Example: 123456
    * @bodyParam phone_2 string required Example: 123456
    * @bodyParam contact_for_sms string required Example: 123456
    * @bodyParam site_title string required Example: 
    * @bodyParam site_link string required Example: 
    * @bodyParam copy_right_text string required Example: 
    * @bodyParam user_app_version string required Example: 
    * @bodyParam driver_app_version string required Example: 
    * @bodyParam header_text string required Example: 
    * @bodyParam maximum_distance string required Example: 
    * @bodyParam waiting_time_cost string required Example: 
    * @bodyParam first_trip_discount string required Example: 
    * @bodyParam return_trip_discount string required Example: 
    * @bodyParam promotional_discount string required Example: 
    * @bodyParam commission_percentage string required Example: 
    * @bodyParam buffer_time string required Example: 
    * @bodyParam is_sms_enabled string required Example: 
    * @bodyParam social_links array required Example: 
    * @response {
        "status": true,
        "message": "Site Settings Update successfully"
    }
    */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" =>  "required|email",
            "phone" =>  "required",
            'site_title'=>['required'],
            'site_link'=>['required'],
            'site_link'=>['contact_for_sms'],
            "copy_right_text" =>  "required",
            "user_app_version" =>  "required",
            "driver_app_version" =>  "required",
            "header_text" =>  "required",
            "maximum_distance" =>  "required|numeric",
            "waiting_time_cost" =>  "required|numeric",
            "first_trip_discount" =>  "required|numeric",
            "return_trip_discount" =>  "required|numeric",
            "promotional_discount" =>  "required|numeric",
            "commission_percentage" =>  "required|numeric",
            "buffer_time" =>  "required|numeric",
            "is_sms_enabled" =>  "required|numeric",
            "phone_2" =>  "required",
            "social_links" =>  "required|array",
        ]);
        
        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $setting = Setting::first();

        if($request->hasFile('logo')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->logo->getClientOriginalExtension();       
            $request->logo->storeAs('public/images',$image);
            $fileName = 'images/'.$image;
            if(isset($setting->logo))
            {
                @unlink(storage_path('app/public/' .$setting->logo));
            }
        }
        else{

            $fileName = $setting->logo;
        } 
        if($request->hasFile('cover_image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->cover_image->getClientOriginalExtension();       
            $request->cover_image->storeAs('public/images',$image);
            $fileName2 = 'images/'.$image;
            if(isset($setting->cover_image))
            {
                @unlink(storage_path('app/public/' .$setting->cover_image));
            }
        }
        else{

            $fileName2 = $setting->cover_image;
        } 

        $setting->update([
            'site_title' => $request->site_title,
            'site_link' => $request->site_link,
            'copy_right_text' => $request->copy_right_text,
            'user_app_version' => $request->user_app_version,
            'driver_app_version' => $request->driver_app_version,
            'header_text' => $request->header_text,
            'maximum_distance' => $request->maximum_distance,
            'waiting_time_cost' => $request->waiting_time_cost,
            'first_trip_discount' => $request->first_trip_discount,
            'return_trip_discount' => $request->return_trip_discount,
            'promotional_discount' => $request->promotional_discount,
            'commission_percentage' => $request->commission_percentage,
            'buffer_time' => $request->buffer_time,
            'is_sms_enabled' => $request->is_sms_enabled,
            'email' => $request->email,
            'phone' => $request->phone,
            'phone_2' => $request->phone_2,
            'contact_for_sms' => $request->contact_for_sms,
            'logo' => $fileName,
            'cover_image' => $fileName2,
        ]);

        if(count($request->social_links) > 0)
        {
            foreach($request->social_links as $key=>$item)
            {
                if(isset($item['id']))
                {
                    $oldLink = SocialLink::find($item['id']);
                    if($oldLink)
                    {
                        $oldLink->update([
                            'link' => $item['link'],
                        ]);
                    }
                }
                else{

                    if(isset($item['link']))
                    {
                        SocialLink::create([
                            'link' => $item['link'],
                        ]);
                    }
                }
            }
            
                                    
        }

        $setting = Setting::first();
        return response()->json([
            'status' => true,
            'message' => 'Site Settings Update successfully',
        ]);
    }
}
