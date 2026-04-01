<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Testimonial;
/**
 * @group  Super Admin Testimonial Management
 *
 * APIs for managing Testimonial
 */
class TestimonialController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: Testimonial name
     * @response  {
        "status": true,
        "message": "Testimonial List",
        "data": [
            {
                "id": 1,
                "name": "Amit Prajapati",
                "active": 1,
                "image": "testimonial_images/1730175973-2281.jpg",
                "image_path": "http://localhost/quickcab-api/storage/app/public/testimonial_images/1730175973-2281.jpg"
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

        $query = Testimonial::select('id','name','image','active')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $testimonials = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Testimonial List",
             "data" => $testimonials,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  name string required  Example: Testimonial name
    * @bodyParam  description string required  Example: Testimonial description
    * @bodyParam  image file required  Example: 
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Testimonial added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" =>  "required",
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
            $request->image->storeAs('public/testimonial_images',$image);
            $fileName = 'testimonial_images/'.$image;
           
        }
        else{

            $fileName = null;
        } 

        $testimonial = Testimonial::create([
            'name' => $request->name,
            'image' => $fileName,
            'description' => $request->description,
            'active' => $request->active,
        ]);

            
        return response()->json([
            "status" => true,
            "message" => "Testimonial added successfully",
        ]);
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Testimonial View",
        "data": {
            "id": 1,
            "name": "Amit Prajapati",
            "designation": null,
            "image": "testimonial_images/1730175973-2281.jpg",
            "description": "It was our first experience in Imphal with Quick Cab Taxi Service. It's Affordable,secure. The customer support team,car,driver all are very good. Fully satisfied :) Thanks Quick Cab for making my trip memorable.",
            "rating": null,
            "active": 1,
            "created_at": "2024-10-29T04:26:13.000000Z",
            "updated_at": "2024-10-29T04:26:13.000000Z",
            "image_path": "http://localhost/quickcab-api/storage/app/public/testimonial_images/1730175973-2281.jpg"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:testimonials",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $testimonial = Testimonial::where('id',$request->id)->first();

        if($testimonial)
        {
            return response()->json([
                "status" => true,
                "message" => "Testimonial View",
                "data" => $testimonial
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Testimonial not found",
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
        "message": "Testimonial updated successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:testimonials",
        ]);
        
        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        
        $testimonial = Testimonial::where('id',$request->id)->first();


        $validator = Validator::make($request->all(), [
            "name" =>  "required",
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
            $request->image->storeAs('public/testimonial_images',$image);
            $fileName = 'testimonial_images/'.$image;
            if(isset($testimonial->image))
            {
                @unlink(storage_path('app/public/' .$testimonial->image));
            }
        }
        else{

            $fileName = $testimonial->image;
        } 
        
        $testimonial->update([
            'name' => $request->name,
            'image' => $fileName,
            'description' => $request->description,
            'active' => $request->active,
        ]);

        return response()->json([
            "status" => true,
            "message" => "Testimonial updated successfully",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Testimonial delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:testimonials",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $testimonial = Testimonial::where('id',$request->id)->first();

        if($testimonial)
        {
            $testimonial->delete();
            return response()->json([
                "status" => true,
                "message" => "Testimonial deleted successfully",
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
    "message": "Testimonial changed successfully",
}
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:testimonials",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $testimonial = Testimonial::where('id',$request->id)->first();

        if($testimonial)
        {
            $testimonial->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Testimonial status changed successfully",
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
