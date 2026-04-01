<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Banner;

/**
 * @group  Super Admin Banner Management
 *
 * APIs for managing basic Banner
 */
class BannerController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: category name
     * @response  {
        "status": true,
        "message": "Banner List",
        "data": [
            {
                "id": 1,
                "page_name": "About Us",
                "banner_text": "About Us",
                "banner": null,
                "active": 1,
                "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
            },
            {
                "id": 2,
                "page_name": "Contact Us",
                "banner_text": "Contact Us",
                "banner": null,
                "active": 1,
                "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
            },
            {
                "id": 3,
                "page_name": "Drive",
                "banner_text": "Drive",
                "banner": null,
                "active": 1,
                "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
            },
            {
                "id": 4,
                "page_name": "Terms and Conditions",
                "banner_text": "Terms and Conditions",
                "banner": null,
                "active": 1,
                "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
            },
            {
                "id": 5,
                "page_name": "Privacy Policy",
                "banner_text": "Privacy Policy",
                "banner": null,
                "active": 1,
                "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
            }
        ],
        "total_count": 5
    }
    */

    public function index(Request $request)
    {
       
        $offset = 0;
        $limit = 10;
        
        if($request->limit)
            $limit = $request->limit;
        
        if($request->offset >0 )
        {
            $offset = $limit*($request->offset-1);
        }


        $query = Banner::select('id','page_name', 'banner_text','banner', 'active')->orderBy('id', 'asc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $banners = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Banner List",
             "data" => $banners,
             "total_count" => $total_count
         ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Banner View",
        "data": {
            "id": 1,
            "page_name": "About Us",
            "banner_text": "About Us",
            "banner": null,
            "active": 1,
            "image_path": "http://localhost/quickcab-api/public/assets/images/banner.jpg"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:banners",
        ]);
        
       

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $banner = Banner::select('id','page_name', 'banner_text','banner', 'active')->where('id',$request->id)->first();

        if($banner)
        {
            return response()->json([
                "status" => true,
                "message" => "Banner View",
                "data" => $banner
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Page not found",
        ]);
    }
     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 
    * @bodyParam  banner_text string required  Example: 
    * @bodyParam  banner file   Example: 
	* @response  {
        "status": true,
        "message": "Cms update successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:banners,id",
            "banner_text" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $banner = Banner::where('id', $request->id)->first();

        if($request->hasFile('banner')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->banner->getClientOriginalExtension();       
            $request->banner->storeAs('public/images',$image);
            $fileName = 'images/'.$image;
            if(isset($banner->banner))
            {
                @unlink(storage_path('app/public/' .$banner->banner));
            }
        }
        else{

            $fileName = $banner->banner;
        } 
        $banner->update([
            'banner_text' => $request->banner_text,
            'description' => $request->description,
            'banner' => $fileName,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Banner update successfully",
        ]);
    }
}
