<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Seo;

/**
 * @group  Super Admin Seo Management
 *
 * APIs for managing basic Seo
 */
class SeoController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: category name
     * @response  {
        "status": true,
        "message": "Seo List",
        "data": [
            {
                "id": 1,
                "name": "Home",
                "title": "Home",
                "active": 1
            },
            {
                "id": 2,
                "name": "About Us",
                "title": "About Us",
                "active": 1
            },
            {
                "id": 3,
                "name": "Contact Us",
                "title": "Contact Us",
                "active": 1
            },
            {
                "id": 4,
                "name": "Drive",
                "title": "Drive",
                "active": 1
            },
            {
                "id": 5,
                "name": "Terms and Conditions",
                "title": "Terms and Conditions",
                "active": 1
            },
            {
                "id": 6,
                "name": "Privacy Policy",
                "title": "Privacy Policy",
                "active": 1
            }
        ],
        "total_count": 6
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


        $query = Seo::select('id','name','title','active')->orderBy('id', 'asc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $seos = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Seo List",
             "data" => $seos,
             "total_count" => $total_count
         ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Seo View",
        "data": {
            "id": 1,
            "name": "Home",
            "title": "Quick Cab Home",
            "description": "Quick Cab Home",
            "keywords": "Quick Cab Home",
            "active": 1
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:seos",
        ]);
        
       

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $seo = Seo::select('id','name', 'title','description','keywords','active')->where('id',$request->id)->first();

        if($seo)
        {
            return response()->json([
                "status" => true,
                "message" => "Seo View",
                "data" => $seo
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
    * @bodyParam  title string required  Example: 
    * @bodyParam  description string required  Example: 
    * @bodyParam  keywords string required  Example: 
	* @response  {
        "status": true,
        "message": "Seo update successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:seos,id",
            "title" =>  "required",
            "description" =>  "required",
            "keywords" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $seo = Seo::where('id', $request->id)->first();

        $seo->update([
            'title' => $request->title,
            'description' => $request->description,
            'keywords' => $request->keywords,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Seo update successfully",
        ]);
    }
}
