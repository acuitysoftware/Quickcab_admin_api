<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Partner;

/**
 * @group  Super Admin Partner Management
 *
 * APIs for managing basic Partner
 */
class PartnerController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: category name
     * @response  {
        "status": true,
        "message": "Partner List",
        "data": [
            {
                "id": 1,
                "name": "Thingpui Romeo",
                "email": "komjasper1@gmailicom",
                "phone": "8837418432",
                "model_no": "Alto car",
                "pin_code": "795114",
                "ip_address": "193.233.134.93",
                "date": "2024-10-30"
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


        $query = Partner::select('id','name','email','phone','model_no','pin_code','ip_address','date')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $partners = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Partner List",
             "data" => $partners,
             "total_count" => $total_count
         ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Partner View",
        "data": {
            "id": 1,
            "name": "Thingpui Romeo",
            "email": "komjasper1@gmailicom",
            "phone": "8837418432",
            "ip_address": "193.233.134.93",
            "model_no": "Alto car",
            "pin_code": "795114",
            "date": "2024-10-30"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:partners",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $partner = Partner::select('id','name','email','phone','ip_address','model_no','pin_code','date')->where('id',$request->id)->first();

        if($partner)
        {
            return response()->json([
                "status" => true,
                "message" => "Partner View",
                "data" => $partner
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Data not found",
        ]);
    }
    
    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Partner delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:partners",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $partner = Partner::where('id',$request->id)->first();

        if($partner)
        {
            $partner->delete();
            return response()->json([
                "status" => true,
                "message" => "Partner deleted successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Delete not allowed",
            ]);
        }
        
    }
}
