<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Color;
/**
 * @group  Super Admin Car Color Management
 *
 * APIs for managing Color
 */
class ColorController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: 700010
     * @response  {
        "status": true,
        "message": "Color List",
        "data": [
            {
                "id": 1,
                "name": "Red",
                "active": 1
            }
        ],
        "total_count": 1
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


        $query = Color::select('id','name','active')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $colors = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Color List",
             "data" => $colors,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  name string required  Example: 700001
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Color added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:colors",
            "active" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $color = Color::create([
            'name' => $request->name,
            'active' => $request->active,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Color added successfully",
        ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Color View",
        "data": {
            "id": 1,
            "name": "Red",
            "active": 1
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:colors",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $color = Color::select('id','name','active')->where('id',$request->id)->first();

        if($color)
        {
            return response()->json([
                "status" => true,
                "message" => "Color View",
                "data" => $color
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Color not found",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
    * @bodyParam  name string required  Example: 700001
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Color updated successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:colors",
        ]);
        
        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        
        $color = Color::where('id',$request->id)->first();


        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:colors,name,".$color->id,
            "active" =>  "required",

        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        
        $color->update([
            'name' => $request->name,
            'active' => $request->active,
        ]);

        return response()->json([
            "status" => true,
            "message" => "Color updated successfully",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Color delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:colors",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $color = Color::where('id',$request->id)->first();

        if($color)
        {
            $color->delete();
            return response()->json([
                "status" => true,
                "message" => "Color deleted successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Delete not allowed",
            ]);
        }
        
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 2
    * @bodyParam  status string required  Example: 0/1
	* @response  {
    "status": true,
    "message": "Color changed successfully",
}
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:colors",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $color = Color::where('id',$request->id)->first();

        if($color)
        {
            $color->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Color Status changed successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Data not found",
            ]);
        }
    }
}
