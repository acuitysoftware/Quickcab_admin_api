<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Contact;

/**
 * @group  Super Admin Contact Management
 *
 * APIs for managing basic Contact
 */
class ContactController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: category name
     * @response  {
        "status": true,
        "message": "Contact List",
        "data": [
            {
                "id": 1,
                "name": "Ram Das",
                "email": "ram@gmail.com",
                "phone": "9876545434",
                "ip_address": "127.0.0.1",
                "date": "2024-10-29"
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


        $query = Contact::select('id','name','email','phone','ip_address','date')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $contacts = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Contact List",
             "data" => $contacts,
             "total_count" => $total_count
         ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Contact View",
        "data": {
            "id": 1,
            "name": "Ram Das",
            "email": "ram@gmail.com",
            "phone": "9876545434",
            "ip_address": "127.0.0.1",
            "date": "2024-10-29",
            "description": "Lorem ipsum"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:contacts",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $contact = Contact::select('id','name','email','phone','ip_address','date','description')->where('id',$request->id)->first();

        if($contact)
        {
            return response()->json([
                "status" => true,
                "message" => "Contact View",
                "data" => $contact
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
        "message": "Contact delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:contacts",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $contact = Contact::where('id',$request->id)->first();

        if($contact)
        {
            $contact->delete();
            return response()->json([
                "status" => true,
                "message" => "Contact deleted successfully",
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
