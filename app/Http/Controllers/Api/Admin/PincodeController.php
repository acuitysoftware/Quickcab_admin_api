<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Pincode;
/**
 * @group  Super Admin Pincode Management
 *
 * APIs for managing Pincode
 */
class PincodeController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: 700010
     * @response  {
        "status": true,
        "message": "Pincode List",
        "data": [
            {
                "id": 1,
                "pin_code": "700045",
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


        $query = Pincode::select('id','pin_code','active')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('pin_code',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $pincodes = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Pincode List",
             "data" => $pincodes,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  pin_code string required  Example: 700001
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Pincode added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "pin_code" =>  "required|digits:6|unique:pincodes",
            "active" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $pincode = Pincode::create([
            'pin_code' => $request->pin_code,
            'active' => $request->active,
            'charge' => 0.00,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Pincode added successfully",
        ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Pincode View",
        "data": {
            "id": 1,
            "pin_code": "700045",
            "active": 1
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:pincodes",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $pincode = Pincode::select('id','pin_code','active')->where('id',$request->id)->first();

        if($pincode)
        {
            return response()->json([
                "status" => true,
                "message" => "Pincode View",
                "data" => $pincode
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Pincode not found",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
    * @bodyParam  pin_code string required  Example: 700001
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Pincode updated successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:pincodes",
        ]);
        
        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        
        $pincode = Pincode::where('id',$request->id)->first();


        $validator = Validator::make($request->all(), [
            "pin_code" =>  "required|digits:6|unique:pincodes,pin_code,".$pincode->id,
            "active" =>  "required",

        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        
        $pincode->update([
            'pin_code' => $request->pin_code,
            'active' => $request->active,
        ]);

        return response()->json([
            "status" => true,
            "message" => "Pincode updated successfully",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Pincode delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:pincodes",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $pincode = Pincode::where('id',$request->id)->first();

        if($pincode)
        {
            $pincode->delete();
            return response()->json([
                "status" => true,
                "message" => "Pincode deleted successfully",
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
    "message": "Pincode changed successfully",
}
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:pincodes",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $pincode = Pincode::where('id',$request->id)->first();

        if($pincode)
        {
            $pincode->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Pincode status changed successfully",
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
