<?php

namespace App\Http\Controllers\Api\Admin;

use Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
/**
 * @group  Super Admin Service Management
 *
 * APIs for managing Service
 */
class ServiceController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: service name
     * @response  {
        "status": true,
        "message": "service List",
        "data": [
            {
                "id": 1,
                "name": "QuickCab City Taxi",
                "active": 1,
                "image": "service_images/1729831947-3604.png",
                "image_path": "http://localhost/quickcab-api/storage/app/public/service_images/1729831947-3604.png"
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


        $services = Service::select('id','name','image', 'active')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $services->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $services->count();
        $services = $services->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "service List",
             "data" => $services,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  name string required  Example: service name
    * @bodyParam  description string required  Example: service description
    * @bodyParam  image file required  Example: 
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Service added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:services",
            "image" =>  "required",
            "description" =>  "required",
            "active" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/service_images',$image);
            $fileName = 'service_images/'.$image;
           
        }
        else{

            $fileName = null;
        } 

        $service = Service::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => $fileName,
            'description' => $request->description,
            'active' => $request->active,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Service added successfully",
        ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Service View",
        "data": {
            "id": 1,
            "name": "QuickCab City Taxi",
            "slug": "quickcab-city-taxi",
            "image": "service_images/1729831947-3604.png",
            "description": "Cab booking has never been this easy. Book a cab with QuickCab in under a minute and we will delight you with the best quality service. Book a ride on our App and have a chauffeured cab right at your doorstep! You travel anywhere in the city with our well trained and verified driver-partners in an air-conditioned cab of your choice – Just Go, Luxury or Premier. QuickCab's expert drivers are all verified and held to the utmost professional standards. They undergo a great deal of training and sensitization to ensure that our customers' experience is truly exemplary. We also provide doorstep pickup and drops at no extra charge. In addition to our customer centric promises of quality, we are also proud of the numerous car choices that we provide to our customers.",
            "active": 1,
            "created_at": "2024-10-25T04:52:28.000000Z",
            "updated_at": "2024-10-25T04:52:28.000000Z",
            "image_path": "http://localhost/quickcab-api/storage/app/public/service_images/1729831947-3604.png"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:services",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $service = Service::where('id',$request->id)->first();

        if($service)
        {
            return response()->json([
                "status" => true,
                "message" => "Service View",
                "data" => $service
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Service not found",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
    * @bodyParam  name string required  Example: Servive name
    * @bodyParam  description string required  Example: Servive description
    * @bodyParam  image file  Example: 
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Service updated successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:services",
        ]);
        
        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        
        $service = Service::where('id',$request->id)->first();


        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:services,name,".$service->id,
            "description" =>  "required",
            "active" =>  "required",

        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/service_images',$image);
            $fileName = 'service_images/'.$image;
            if(isset($service->image))
            {
                @unlink(storage_path('app/public/' .$service->image));
            }
        }
        else{

            $fileName = $service->image;
        } 
        
        $service->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => $fileName,
            'description' => $request->description,
            'active' => $request->active,
        ]);

        return response()->json([
            "status" => true,
            "message" => "Service updated successfully",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Service delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:services",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $service = Service::where('id',$request->id)->first();

        if($service)
        {
            $service->delete();
            return response()->json([
                "status" => true,
                "message" => "Service deleted successfully",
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
    "message": "service changed successfully",
}
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:services",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $service = Service::where('id',$request->id)->first();

        if($service)
        {
            $service->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Service Status changed successfully",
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
