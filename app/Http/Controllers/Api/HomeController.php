<?php

namespace App\Http\Controllers\Api;

use Mail;
use App\Models\Setting;
use App\Models\Cms;
use App\Models\Gallery;
use App\Models\Slider;
use App\Models\Banner;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\ContactMailSendToUser;
use App\Mail\ContactMailSendToAdmin;
/**
 * @group Cms Management
 *
 * APIs for managing  Cms
 */
class HomeController extends Controller
{
    /** 
    * @response  {
        "status": true,
        "message": "Site Settings",
        "data": {
            "email": "admin@gmail.com",
            "phone": "9876543210",
            "map": "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d117925.35231277325!2d88.26495090163961!3d22.53540637448262!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f882db4908f667%3A0x43e330e68f6c2cbc!2sKolkata%2C%20West%20Bengal!5e0!3m2!1sen!2sin!4v1728883247744!5m2!1sen!2sin",
            "address": "Kolkata",
            "opening_hours": "Mon-Fri 9.00-21.00,\nSat-Sun 9.00-17.00,",
            "logo": "images/1728883337-3762.png",
            "logo_path": "http://localhost/luxurycorporatecars/storage/app/public/images/1728883337-3762.png"
        }
    }
    */
    public function siteSettings(Request $request)
    {
        $siteSetting = Setting::select('email','phone','map','address', 'opening_hours','logo')->first();

        return response()->json([
            'status' => true,
            'message' => 'Site Settings',
            'data' => $siteSetting,
        ]);
    }

    /** 
    * @response  {
        "status": true,
        "message": "Home Cms",
        "data": {
            "id": 1,
            "slug": "home",
            "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>\n",
            "title_2": "Where does it come from?",
            "title_3": "Where does it come from?",
            "title_4": "Where does it come from?",
            "description_2": "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum",
            "description_3": "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum",
            "description_4": "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum",
            "image_1": "cms_images/1727423000-5062.jpeg",
            "image_1_path": "http://localhost/luxurycorporatecars/storage/app/public/cms_images/1727423000-5062.jpeg",
            "image_2_path": null,
            "image_3_path": null
        }
    }
    */
    public function home(Request $request)
    {
        $cms = Cms::select('id','slug','description','title_2','title_3','title_4','description_2','description_3', 'description_4','image_1')->where('slug', 'home')->first();

        return response()->json([
            'status' => true,
            'message' => 'Home Cms',
            'data' => $cms,
        ]);
    }

    /** 
    * @response  {
        "status": true,
        "message": "About Us Cms",
        "data": {
            "id": 2,
            "slug": "about-us",
            "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n",
            "image_1": "cms_images/1727420557-5742.jpg",
            "image_1_path": "http://localhost/luxurycorporatecars/storage/app/public/cms_images/1727420557-5742.jpg",
            "image_2_path": null,
            "image_3_path": null
        }
    }
    */
    public function aboutUs(Request $request)
    {
        $cms = Cms::select('id','slug','description','image_1')->where('slug', 'about-us')->first();

        return response()->json([
            'status' => true,
            'message' => 'About Us Cms',
            'data' => $cms,
        ]);
    }

    /** 
    * @response  {
        "status": true,
        "message": "Service Cms",
        "data": {
            "id": 5,
            "slug": "service",
            "title": "Lorem Ipsum is simply dummy text of the printing and typesetting industry",
            "description": "<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>\n",
            "title_2": "Lorem Ipsum is simply dummy text of the printing and typesetting industry",
            "title_3": "Lorem Ipsum is simply dummy text of the printing and typesetting industry",
            "description_2": "<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>\n",
            "image_1": "cms_images/1727427101-5396.png",
            "image_2": "cms_images/1727427101-6643.png",
            "image_1_path": "http://localhost/luxurycorporatecars/storage/app/public/cms_images/1727427101-5396.png",
            "image_2_path": "http://localhost/luxurycorporatecars/storage/app/public/cms_images/1727427101-6643.png",
            "image_3_path": null
        }
    }
    */
    public function service(Request $request)
    {
        $cms = Cms::select('id','slug','title','description','title_2','title_3','description_2','image_1','image_2')->where('slug', 'service')->first();

        return response()->json([
            'status' => true,
            'message' => 'Service Cms',
            'data' => $cms,
        ]);
    }
    /** 
    * @response  {
        "status": true,
        "message": "Why Choose Us Cms",
        "data": {
            "id": 5,
            "slug": "service",
            "title": "Lorem Ipsum is simply dummy text of the printing and typesetting industry",
            "description": "<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>\n",
            "description_2": "<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</p>\n",
            "description_3": null,
            "description_4": null,
            "image_1": "cms_images/1727427101-5396.png",
            "image_1_path": "http://localhost/luxurycorporatecars/storage/app/public/cms_images/1727427101-5396.png",
            "image_2_path": null,
            "image_3_path": null
        }
    }
    */
    public function whyChooseUs(Request $request)
    {
        $cms = Cms::select('id','slug','title','description','description_2', 'description_3', 'description_4', 'image_1',)->where('slug', 'why-choose-us')->first();

        return response()->json([
            'status' => true,
            'message' => 'Why Choose Us Cms',
            'data' => $cms,
        ]);
    }
    /** 
    * @response  {
        "status": true,
        "message": "Terms and Conditions",
        "data": {
            "id": 3,
            "slug": "terms-and-conditions",
            "title": "Terms and Conditions",
            "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n",
            "image_1_path": null,
            "image_2_path": null,
            "image_3_path": null
        }
    }
    */
    public function termsAndConditions(Request $request)
    {
        $cms = Cms::select('id','slug','title','description')->where('slug', 'terms-and-conditions')->first();

        return response()->json([
            'status' => true,
            'message' => 'Terms and Conditions',
            'data' => $cms,
        ]);
    }
    /** 
    * @response  {
        "status": true,
        "message": "Privacy Policy Cms",
        "data": {
            "id": 4,
            "slug": "privacy-policy",
            "title": "Privacy Policy",
            "description": "<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n\n<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\n",
            "image_1_path": null,
            "image_2_path": null,
            "image_3_path": null
        }
    }
    */
    public function privacyPolicy(Request $request)
    {
        $cms = Cms::select('id','slug','title','description')->where('slug', 'privacy-policy')->first();

        return response()->json([
            'status' => true,
            'message' => 'Privacy Policy Cms',
            'data' => $cms,
        ]);
    }
    /** 
    * @response  {
        "status": true,
        "message": "Gallery",
        "data": [
            {
                "id": 1,
                "image": "gallery_images/1728885726-6976.jpg",
                "active": 1,
                "image_path": "http://localhost/luxurycorporatecars/storage/app/public/gallery_images/1728885726-6976.jpg"
            },
            {
                "id": 2,
                "image": "gallery_images/1728885726-3718.jpg",
                "active": 1,
                "image_path": "http://localhost/luxurycorporatecars/storage/app/public/gallery_images/1728885726-3718.jpg"
            }
        ]
    }
    */
    public function gallery(Request $request)
    {
        $galleries = Gallery::select('id','image', 'active')->where('active', 1)->get();

        return response()->json([
            'status' => true,
            'message' => 'Gallery',
            'data' => $galleries,
        ]);
    }
    /** 
    * @response  {
        "status": true,
        "message": "Sliders",
        "data": [
            {
                "id": 1,
                "title": "lorem ipsum",
                "image": "slider_images/1728913233-9088.jpg",
                "active": 1,
                "image_path": "http://localhost/luxurycorporatecars/storage/app/public/slider_images/1728913233-9088.jpg"
            }
        ]
    }
    */
    public function sliders(Request $request)
    {
        $sliders = Slider::select('id','title','image', 'active')->where('active', 1)->get();

        return response()->json([
            'status' => true,
            'message' => 'Sliders',
            'data' => $sliders,
        ]);
    }
    /** 
     * @bodyParam  slug string required  Example: home/about-us/contact-us/service/gallery/terms-and-conditions/privacy-policy
    * @response  {
        "status": true,
        "message": "Banner",
        "data": {
            "id": 1,
            "banner_text": "Home",
            "banner": null,
            "active": 1,
            "image_path": "http://localhost/storage/app/public/"
        }
    }
    */
    public function banner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "slug" =>  "required|exists:banners,slug",
        ]);

        if ($validator->errors()->has('slug')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('slug')[0]]);
        }

        $banner = Banner::select('id', 'banner_text', 'banner', 'active')->where('slug', $request->slug)->first();

        return response()->json([
            'status' => true,
            'message' => 'Banner',
            'data' => $banner,
        ]);
    }

    /** 
    * @bodyParam  name string required  Example: John
    * @bodyParam  phone string required  Example: 9876543210
    * @bodyParam  email string required  Example: test@test.com
    * @bodyParam  message string required  Example: Test Msg
    * @response  {
        "status": true,
        "message": "Mail Send Successfully"
    }
    */
    public function contactForm(Request $request)
    {
        $validator  =   Validator::make($request->all(), [
            "name"  =>  "required",
            "email"  =>  "required|email|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix",
            "phone"  =>  "required|digits:10",
            "message"  =>  "required",
        ]);
        
        if ($validator->errors()->has('name')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('name')[0]]);
        }
        if ($validator->errors()->has('phone')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('phone')[0]]);
        }
        if ($validator->errors()->has('email')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('email')[0]]);
        }
        if ($validator->errors()->has('message')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('message')[0]]);
        }
        $data = [
            'name' =>$request->name,
            'phone' =>$request->phone,
            'email' =>$request->email,
            'message' =>$request->message,
        ];

        $admin = Setting::first();
        
        Mail::to($admin->email)->send(new ContactMailSendToAdmin($data));
                
        $mail_data  = ['email' => $request->email];
        Mail::to($request->email)->send(new ContactMailSendToUser($mail_data));
        return response()->json([
            "status" => true,
            "message" => "Mail Send Successfully",
        ]);

    }
}
