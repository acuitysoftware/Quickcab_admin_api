<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\CarCategory;
use App\Models\CarCategoryPrice;
use App\Models\CarModel;

/**
 * @group  Super Admin Car Model Management
 *
 * APIs for managing Car Model
 */
class CarModelController extends Controller
{
    /** 
    * @authenticated
    * @response  {
        "status": true,
        "message": "All Car Type List",
        "data": [
            {
                "id": 1,
                "name": "Auto",
                "active": 1,
                "image_path": null,
                "slider_image_path": null
            }
        ]
    }
    */

    public function allCarCategoryList(Request $request)
    {

        
        $categories = CarCategory::select('id','name', 'active')->orderBy('id', 'desc')->get();

        return response()->json([
             "status" => true,
             "message" => "All Car Type List",
             "data" => $categories,
         ]);
    }
    /** 
    * @authenticated
    * @bodyParam search_name string Example: Car Type name
     * @response  {
        "status": true,
        "message": "Car Model Type List",
        "data": [
            {
                "id": 1,
                "name": "Auto",
                "car_models_count": 1,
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


        $query = CarCategory::select('id','name', 'active')->withCount('car_models','active_car_models')->having('car_models_count' ,'>',0)->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where('name',  'like', '%' . $request->search_name . '%');
        }

        $total_count = $query->count();
        $car_categories = $query->offset($offset)->limit($limit)->get();

        $data = $car_categories->map(function ($category) {
            
            return [
                'id' => $category->id,
                'name' => $category->name,
                'car_models_count' => $category->car_models_count,
                'active' => $category->active_car_models_count==0?0:1,
            ];
        });

        return response()->json([
             "status" => true,
             "message" => "Car Model Type List",
             "data" => $data,
             "total_count" => $total_count
         ]);
    }
    
   

     /** 
    * @authenticated
    * @bodyParam  car_category_id string required  Example: Car Type name
    * @bodyParam  models array required  Example: ['model_name' => "New model",'image' => ""]
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Car model added successfully"
    }
	 */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_category_id" =>  "required|exists:car_categories,id|unique:car_categories,id",
            "models" =>  "required|array",
            "active" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        if(isset($request->models) && count($request->models) >0)
        {
            foreach($request->models as $key=>$item)
            {
                $validator = Validator::make($item, [
                    "model_name" =>  "required|unique:car_models,model_name",
                    "image" =>  "required|image",
                ]);
        
                if ($validator->fails()) {
                    $errors = $validator->errors()->all();
                    foreach($errors as $error)
                        return response()->json(['status'=>false, "message" =>  $error]);
                }
            }
        }

        $car_model = false;
        if(isset($request->models) && count($request->models) >0)
        {
            foreach($request->models as $key=>$item)
            {
                $fileName = null;
                if(isset($item['image']) && gettype($item['image']) != 'string'){
                    $image = time() . '-' . rand(1000, 9999) . '.' . $item['image']->getClientOriginalExtension(); 
                    $item['image']->storeAs('public/car_model_images',$image);
                    $fileName = 'car_model_images/'.$image;

                    $car_model = CarModel::create([
                        'car_category_id' => $request->car_category_id,
                        'model_name' => $item['model_name'],
                        'image' => $fileName,
                        'active' => $request->active,
                    ]);
                }
            
            } 
        } 

        

        if($car_model)
        {
            return response()->json([
                "status" => true,
                "message" => "Car Model added successfully",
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
        $car_category = CarCategory::with('car_models','active_car_models')->withCount('active_car_models')->where('id',$request->id)->first();

        $category['id'] =  $car_category->name;
        $category['name'] =  $car_category->name;
        $category['active'] =  $car_category->active_car_models_count==0?0:1;
        if($category)
        {
            $category['car_models'] = $car_category->car_models()->select('id','car_category_id','model_name','image','active')->get();
            return response()->json([
                "status" => true,
                "message" => "Car models View",
                "data" => $category,
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Car models not found",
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
            "car_category_id" =>  "required|exists:car_categories,id",
            "models" =>  "required|array",
            "active" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        if(isset($request->models) && count($request->models) >0)
        {
            foreach($request->models as $key=>$item)
            {
                if(isset($item['id']))
                {
                    $old_model = CarModel::find($item['id']);
                    $validator = Validator::make($item, [
                        "model_name" =>  "required|unique:car_models,model_name,except,".$old_model->id,
                        "image" =>  "nullable|image",
                    ]);

                }
                else{
                    $validator = Validator::make($item, [
                        "model_name" =>  "required|unique:car_models,model_name",
                        "image" =>  "required|image",
                    ]);
                }
        
                if ($validator->fails()) {
                    $errors = $validator->errors()->all();
                    foreach($errors as $error)
                        return response()->json(['status'=>false, "message" =>  $error]);
                }
            }
        }
        
        $car_model = false;
        if(isset($request->models) && count($request->models) >0)
        {
            foreach($request->models as $key=>$item)
            {
                $fileName = null;
                if(isset($item['image']) && gettype($item['image']) != 'string'){
                    $image = time() . '-' . rand(1000, 9999) . '.' . $item['image']->getClientOriginalExtension(); 
                    $item['image']->storeAs('public/car_model_images',$image);
                    $fileName = 'car_model_images/'.$image;

                }
                if(isset($item['id']))
                {
                    $car_model = CarModel::find($item['id']);
                    
                    $car_model->update([
                        'car_category_id' => $request->car_category_id,
                        'model_name' => $item['model_name'],
                        'image' => $fileName?$fileName:$car_model->image,
                        'active' => $request->active,
                    ]);
                }
                else{

                    $car_model = CarModel::create([
                        'car_category_id' => $request->car_category_id,
                        'model_name' => $item['model_name'],
                        'image' => $fileName,
                        'active' => $request->active,
                    ]);
                }
                
            } 
        } 

        return response()->json([
            "status" => true,
            "message" => "Car model updated successfully",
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
       
        $car_category = CarCategory::withCount('car_models')->having('car_models_count', '>',0)->where('id',$request->id)->first();

        if($car_category)
        {
            CarModel::where('car_category_id', $car_category->id)->delete();
            return response()->json([
                "status" => true,
                "message" => "Car Models deleted successfully",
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
            CarModel::where('car_category_id', $car_category->id)->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Car model Status changed successfully",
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
