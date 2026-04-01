<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\CarCategory;
use App\Models\CarCategoryPrice;
/**
 * @group  Super Admin Car Category Management
 *
 * APIs for managing Car Category
 */
class CarCategoryController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: Car Type name
     * @response  {
        "status": true,
        "message": "Car Type List",
        "data": [
            {
                "id": 1,
                "name": "Auto",
                "image": "car_category_images/1730196899-8010.png",
                "slider_image": "car_category_images/1730196899-2343.png",
                "active": 1,
                "image_path": "http://localhost/quickcab-api/storage/app/public/car_category_images/1730196899-8010.png",
                "slider_image_path": "http://localhost/quickcab-api/storage/app/public/car_category_images/1730196899-2343.png"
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


        $query = CarCategory::select('id','name', 'image','slider_image', 'active')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $car_categorys = $query->offset($offset)->limit($limit)->get();

        return response()->json([
             "status" => true,
             "message" => "Car Type List",
             "data" => $car_categorys,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  name string required  Example: Car Type name
    * @bodyParam  description string required  Example: Car Type description
    * @bodyParam  image file required  Example: 
    * @bodyParam  slider_image file required  Example: 
    * @bodyParam  prices array required  Example: ['base_price' => "100",'price_per_km' => "50",          'start_time' => "10:00:00",'end_time' => "19:00:00"]
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Car Type added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:car_categories",
            "image" =>  "required",
            "description" =>  "required",
            "slider_image" =>  "required",
            "active" =>  "required",
            "prices" =>  "required|array",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/car_category_images',$image);
            $fileName = 'car_category_images/'.$image;
           
        }
        else{

            $fileName = null;
        } 
        if($request->hasFile('slider_image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->slider_image->getClientOriginalExtension();       
            $request->slider_image->storeAs('public/car_category_images',$image);
            $fileName2 = 'car_category_images/'.$image;
           
        }
        else{

            $fileName2 = null;
        } 

        $car_category = CarCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'active' => $request->active,
            'image' => $fileName,
            'slider_image' => $fileName2,
        ]);

        if($car_category)
        {

            $car_category_prices  = $request->prices;
            /* $car_category_prices  = [
                [
                    'base_price' => "100",
                    'price_per_km' => "50",
                    'start_time' => "10:00:00",
                    'end_time' => "19:00:00",
                ]
            ]; */

            if(count($car_category_prices)>0)
            {
                foreach($car_category_prices as $item)
                {
                    if($item)
                    {
                        $car_category = CarCategoryPrice::create([
                            'car_category_id' => $car_category->id,
                            'base_price' => $item['base_price'],
                            'price_per_km' => $item['price_per_km'],
                            'start_time' => $item['start_time'],
                            'end_time' => $item['end_time'],
                        ]);
                    }
                }
            }
            return response()->json([
                "status" => true,
                "message" => "Car Type added successfully",
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Something went wrong",
        ]);
            
    }

    /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Car Type View",
        "data": {
            "id": 1,
            "name": "Auto",
            "description": "Auto",
            "image": "car_category_images/1730196899-8010.png",
            "slider_image": "car_category_images/1730196899-2343.png",
            "active": 1,
            "created_at": "2024-10-29T09:53:11.000000Z",
            "updated_at": "2024-10-29T10:14:59.000000Z",
            "image_path": "http://localhost/quickcab-api/storage/app/public/car_category_images/1730196899-8010.png",
            "slider_image_path": "http://localhost/quickcab-api/storage/app/public/car_category_images/1730196899-2343.png",
            "prices": [
                {
                    "id": 1,
                    "car_category_id": 1,
                    "base_price": 100,
                    "price_per_km": 50,
                    "start_time": "10:00:00",
                    "end_time": "19:00:00",
                    "active": 1,
                    "created_at": "2024-10-29T10:14:59.000000Z",
                    "updated_at": "2024-10-29T10:14:59.000000Z"
                }
            ]
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:car_categories",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        $car_category = CarCategory::with('prices')->where('id',$request->id)->first();

        if($car_category)
        {
            return response()->json([
                "status" => true,
                "message" => "Car Type View",
                "data" => $car_category
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Car Type not found",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
    * @bodyParam  name string required  Example: Servive name
    * @bodyParam  description string required  Example: Servive description
    * @bodyParam  image file  Example: 
    * @bodyParam  slider_image file  Example: 
    * @bodyParam  prices object required  Example: ["id" => "1",'base_price' => "100",'price_per_km' => "50",  'start_time' => "10:00:00",'end_time' => "19:00:00"]
    * @bodyParam  deleted_ids array required  Example: ["id" => "1","id" => "2"]
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Car Type updated successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:car_categories",
        ]);
        
        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
        
        $car_category = CarCategory::where('id',$request->id)->first();


        $validator = Validator::make($request->all(), [
            "name" =>  "required|unique:car_categories,name,".$car_category->id,
            "description" =>  "required",
            "active" =>  "required|in:0,1",

        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();       
            $request->image->storeAs('public/car_category_images',$image);
            $fileName = 'car_category_images/'.$image;
            if(isset($car_category->image))
            {
                @unlink(storage_path('app/public/' .$car_category->image));
            }
        }
        else{

            $fileName = $car_category->image;
        } 
        if($request->hasFile('slider_image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->slider_image->getClientOriginalExtension();       
            $request->slider_image->storeAs('public/car_category_images',$image);
            $fileName2 = 'car_category_images/'.$image;
            if(isset($car_category->slider_image))
            {
                @unlink(storage_path('app/public/' .$car_category->slider_image));
            }
        }
        else{

            $fileName2 = $car_category->image;
        } 
        
        $car_category->update([
            'name' => $request->name,
            'image' => $fileName,
            'slider_image' => $fileName2,
            'description' => $request->description,
            'active' => $request->active,
        ]);

        $car_category_prices  = $request->prices;
        /* $car_category_prices  = [
            [
                'base_price' => "100",
                'price_per_km' => "50",
                'start_time' => "10:00:00",
                'end_time' => "19:00:00",
            ]
        ]; */

        if(count($car_category_prices)>0)
        {
            foreach($car_category_prices as $item)
            {
                if($item)
                {
                    if(isset($item['id']))
                    {
                        $old_data = CarCategoryPrice::find($item['id']);
                        if(isset($old_data))
                        {
                            $car_category = CarCategoryPrice::create([
                                'car_category_id' => $car_category->id,
                                'base_price' => $item['base_price'],
                                'price_per_km' => $item['price_per_km'],
                                'start_time' => $item['start_time'],
                                'end_time' => $item['end_time'],
                            ]);
                        }
                    }
                    else{
                        if(isset($item['base_price']))
                        {
                            $car_category = CarCategoryPrice::create([
                                'car_category_id' => $car_category->id,
                                'base_price' => $item['base_price'],
                                'price_per_km' => $item['price_per_km'],
                                'start_time' => $item['start_time'],
                                'end_time' => $item['end_time'],
                            ]);
                        }
                    }
                }
            }
        }

        if(isset($request->deleted_ids) &&  count($request->deleted_ids)>0)
        {
            foreach($request->deleted_ids as $item)
            {
                if(isset($item['id']))
                {
                    $data = CarCategoryPrice::where(['id' => $item['id']])->first();
                    if($data)
                    {
                        $data->delete();
                    }
                }
            }
        }

        return response()->json([
            "status" => true,
            "message" => "Car Type updated successfully",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Car Type delete successfully",
    }
	 */
    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:car_categories",
        ]);

        if ($validator->errors()->has('id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('id')[0]]);
        }
       
        $car_category = CarCategory::where('id',$request->id)->first();

        if($car_category)
        {
            $car_category->delete();
            return response()->json([
                "status" => true,
                "message" => "Car Type deleted successfully",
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
    "message": "Car Type changed successfully",
}
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "id" =>  "required|exists:car_categories",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $car_category = CarCategory::where('id',$request->id)->first();

        if($car_category)
        {
            $car_category->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Car Type Status changed successfully",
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
