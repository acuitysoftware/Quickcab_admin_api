<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\CarCategory;
use App\Models\Cms;
use App\Models\Seo;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Testimonial;
class HomeController extends Controller
{
    public function home()
    {
    	$data['title'] = 'Home';
        $data['seo'] = Seo::where('slug','home')->first();
        $data['banner'] = Banner::where('slug','home')->where('active', 1)->first();
        $data['slider'] = Slider::where('active', 1)->latest()->first();
        
        $data['homeCms'] = Cms::where('active', 1)->where('slug','home')->first();
        
    	return view('frontend.pages.home', $data);
    }

    public function aboutUs()
    {
    	$data['title'] = 'About Us';
        $data['seo'] = Seo::where('slug','about-us')->first();
        $data['banner'] = Banner::where('slug','about-us')->where('active', 1)->first();
        $data['cms'] = Cms::where('active', 1)->where('slug','about-us')->first();
    	return view('frontend.pages.about-us', $data);
    }
    public function deleteAccount()
    {
    	$data['title'] = 'Delete Account';
        $data['seo'] = Seo::where('slug','about-us')->first();
        $data['banner'] = Banner::where('slug','about-us')->where('active', 1)->first();
        $data['cms'] = Cms::where('active', 1)->where('slug','about-us')->first();
    	return view('frontend.pages.delete_account', $data);
    }
    public function contactUs()
    {
    	$data['title'] = 'Contact Us';
        $data['seo'] = Seo::where('slug','contact-us')->first();
        $data['testimonials'] = Testimonial::where('active', 1)->latest()->get();
        $data['cars'] = CarCategory::with('prices')->where('active', 1)->latest()->get();
        $data['banner'] = Banner::where('slug','contact-us')->where('active', 1)->first();
        $data['cms'] = Cms::where('active', 1)->where('slug','contact-us')->first();
    	return view('frontend.pages.contact-us', $data);
    }
    public function termConditions()
    {
    	$data['title'] = 'Term and Conditions';
        $data['seo'] = Seo::where('slug','terms-and-conditions')->first();
        $data['banner'] = Banner::where('slug','terms-and-conditions')->where('active', 1)->first();
        $data['cms'] = Cms::where('active', 1)->where('slug','terms-and-policy')->first();
    	return view('frontend.pages.terms-conditions', $data);
    }
    public function privacyPolicy()
    {
    	$data['title'] = 'Privacy Policy';
        $data['seo'] = Seo::where('slug','privacy-policy')->first();
        $data['banner'] = Banner::where('slug','privacy-policy')->where('active', 1)->first();
        $data['cms'] = Cms::where('active', 1)->where('slug','privacy-policy')->first();
    	return view('frontend.pages.privacy-policy', $data);
    }
}
