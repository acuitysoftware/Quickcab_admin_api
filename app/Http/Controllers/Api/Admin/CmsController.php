<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Cms;

/**
 * @group  Super Admin Cms Management
 *
 * APIs for managing basic cms
 */
class CmsController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: category name
     * @response  {
        "status": true,
        "message": "Cms List",
        "data": [
            {
                "id": 1,
                "title": "Home",
                "active": 1
            },
            {
                "id": 2,
                "title": "About Us",
                "active": 1
            },
            {
                "id": 3,
                "title": "Terms and Conditions",
                "active": 1
            },
            {
                "id": 4,
                "title": "Privacy Policy",
                "active": 1
            },
            {
                "id": 5,
                "title": "Drive",
                "active": 1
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


        $cms = Cms::select('id','title','active')->orderBy('id', 'asc');

        if($request->search_name)
        {
            $cms->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $cms->count();
        $cms = $cms->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Cms List",
             "data" => $cms,
             "total_count" => $total_count
         ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
    "status": true,
    "message": "Cms View",
    "data": {
        "id": 5,
        "title": "About Us",
        "active": 1,
        "description": "<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>",
    }
}
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:cms",
        ]);
        
       

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $cms = Cms::select('id','title','active','description')->where('id',$request->id)->first();

        if($cms)
        {
            return response()->json([
                "status" => true,
                "message" => "Cms View",
                "data" => $cms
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
    * @bodyParam  description string required  Example: 
	* @response  {
        "status": true,
        "message": "Cms update successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:cms,id",
            "description" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $cms = Cms::where('id', $request->id)->first();

        $cms->update([
            'description' => $request->description,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Cms update successfully",
        ]);
    }
}
