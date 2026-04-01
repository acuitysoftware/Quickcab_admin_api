<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\CarCategory;
use App\Models\Color;
use App\Models\User;
/**
 * @group  Driver Car Management
 *
 * APIs for managing Car
 */
class DriverCarController extends Controller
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
        $categories = CarCategory::select('id','name', 'active')->where('active', 1)->orderBy('id', 'asc')->get();
        return response()->json([
             "status" => true,
             "message" => "All Car Type List",
             "data" => $categories,
        ]);
    }

    /** 
    * @authenticated
    * @response  {
        "status": true,
        "message": "Car Color List",
        "data": [
            {
                "id": 1,
                "name": "Red",
                "active": 1
            }
        ]
    }
    */

    public function allCarColorList(Request $request)
    {
        $categories = Color::select('id','name', 'active')->where('active', 1)->orderBy('id', 'desc')->get();
        return response()->json([
             "status" => true,
             "message" => "Car Color List",
             "data" => $categories,
         ]);
    }

    /** 
    * @authenticated
    *   @bodyParam  car_category_id string required  Example: 2
    * @response  {
        "status": true,
        "message": "Car Model List",
        "data": [
            {
                "id": 2,
                "model_name": "New model 2",
                "active": 1,
                "image_path": null
            },
            {
                "id": 1,
                "model_name": "New model",
                "active": 1,
                "image_path": null
            }
        ]
    }
    */

    public function allCarModelList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_category_id" =>  "required|exists:car_categories,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        $models = CarModel::select('id','model_name', 'image', 'active')->where('car_category_id', $request->car_category_id)->where('active', 1)->orderBy('id', 'desc')->get();

        return response()->json([
             "status" => true,
             "message" => "Car Model List",
             "data" => $models,
         ]);
    }
    /** 
     * @authenticated
    *   @bodyParam  car_category_id string required  Example: 1
    *   @bodyParam  car_model_id string required  Example: 1
    *   @bodyParam  color_id string required  Example: 1
    *   @bodyParam  registration_no string required  Example: 
    *   @bodyParam  registration_date string required  Example: 
    *   @bodyParam  manufacturing_date string required  Example: 
    *   @bodyParam  fuel_type string required  Example: 1=>Petrol/2=>Diesel,3=>EV
    *   @bodyParam  certificate_front_image file required  Example: 
    *   @bodyParam  certificate_back_image file required  Example: 
    * @response  {
        "status": true,
        "message": "Car add successfully",
        "data": {
            "user_id": 2,
            "car_category_id": "1",
            "car_model_id": "1",
            "color_id": "1",
            "registration_no": "REG-0000001",
            "manufacturing_date": "2020-12-12",
            "registration_date": "2024-01-01",
            "fuel_type": "1",
            "certificate_front_image": "car_certificate_images/1730884150-5336.jpg",
            "certificate_back_image": "car_certificate_images/1730884150-3796.jpg",
            "date": "2024-11-06",
            "updated_at": "2024-11-06T09:09:10.000000Z",
            "created_at": "2024-11-06T09:09:10.000000Z",
            "id": 1,
            "image_path": null
        }
    }
    */

    public function carAdd(Request $request)
    {
        $user = Auth::user();
        $car = Car::where('user_id', $user->id)->first();
        if(is_null($car))
        {
            $validator = Validator::make($request->all(), [
                "car_category_id" =>  "required|exists:car_categories,id",
                "car_model_id" =>  "required|exists:car_models,id",
                "color_id" =>  "required|exists:colors,id",
                "registration_no" =>  "required|unique:cars,registration_no",
                "manufacturing_date" =>  "required",
                "registration_date" =>  "required",
                "fuel_type" =>  "required|in:1,2,3",
                "certificate_front_image" =>  "required|image",
                "certificate_back_image" =>  "required|image",
            ]);
    
            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                foreach($errors as $error)
                    return response()->json(['status'=>false, "message" =>  $error]);
            }
            $checkModel = CarModel::where('id', $request->car_model_id)->where('car_category_id', $request->car_category_id)->first();
            if(is_null($checkModel))
            {
                return response()->json(['status'=>false, "message" =>  "Model not found"]);
            }
            $fileName = null;
            $fileName2 = null;

            if($request->hasFile('certificate_front_image')){
                $image = time() . '-' . rand(1000, 9999) . '.' . $request->certificate_front_image->getClientOriginalExtension(); 
                
                $request->certificate_front_image->storeAs('public/car_certificate_images',$image);
                $fileName = 'car_certificate_images/'.$image;
                if(isset($licence->certificate_front_image))
                {
                    @unlink(storage_path('app/public/' .$licence->certificate_front_image));
                }
                
            }
            
            if($request->hasFile('certificate_back_image')){
                $image = time() . '-' . rand(1000, 9999) . '.' . $request->certificate_back_image->getClientOriginalExtension(); 
                
                $request->certificate_back_image->storeAs('public/car_certificate_images',$image);
                $fileName2 = 'car_certificate_images/'.$image;
                if(isset($licence->certificate_back_image))
                {
                    @unlink(storage_path('app/public/' .$licence->certificate_back_image));
                }
                
            }

            $car = Car::create([
                'user_id' => $user->id,
                'car_category_id' => $request->car_category_id,
                'car_model_id' => $request->car_model_id,
                'color_id' => $request->color_id,
                'registration_no' => $request->registration_no,
                'manufacturing_date' => $request->manufacturing_date,
                'registration_date' => $request->registration_date,
                'fuel_type' => $request->fuel_type,
                'certificate_front_image' => $fileName,
                'certificate_back_image' => $fileName2,
                'date' => date('Y-m-d'),
            ]);
    
            return response()->json([
                 "status" => true,
                 "message" => "Car add successfully",
                 "data" => $car,
             ]);
        }
        else{
            $validator = Validator::make($request->all(), [
                "car_category_id" =>  "required|exists:car_categories,id",
                "car_model_id" =>  "required|exists:car_models,id",
                "color_id" =>  "required|exists:colors,id",
                "registration_no" =>  "required|unique:cars,registration_no,".$car->id,
                "manufacturing_date" =>  "required",
                "registration_date" =>  "required",
                "fuel_type" =>  "required|in:1,2,3",
                "certificate_front_image" =>  "nullable|image",
                "certificate_back_image" =>  "nullable|image",
            ]);
    
            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                foreach($errors as $error)
                    return response()->json(['status'=>false, "message" =>  $error]);
            }
            $checkModel = CarModel::where('id', $request->car_model_id)->where('car_category_id', $request->car_category_id)->first();
            if(is_null($checkModel))
            {
                return response()->json(['status'=>false, "message" =>  "Model not found"]);
            }
            $fileName = null;
            $fileName2 = null;

            if($request->hasFile('certificate_front_image')){
                $image = time() . '-' . rand(1000, 9999) . '.' . $request->certificate_front_image->getClientOriginalExtension(); 
                
                $request->certificate_front_image->storeAs('public/car_certificate_images',$image);
                $fileName = 'car_certificate_images/'.$image;
                if(isset($licence->certificate_front_image))
                {
                    @unlink(storage_path('app/public/' .$licence->certificate_front_image));
                }
                
            }
            else{
                
                $fileName = $car->certificate_front_image;
            }
            
            if($request->hasFile('certificate_back_image')){
                $image = time() . '-' . rand(1000, 9999) . '.' . $request->certificate_back_image->getClientOriginalExtension(); 
                
                $request->certificate_back_image->storeAs('public/car_certificate_images',$image);
                $fileName2 = 'car_certificate_images/'.$image;
                if(isset($licence->certificate_back_image))
                {
                    @unlink(storage_path('app/public/' .$licence->certificate_back_image));
                }
                
            }
            else{
                $fileName2 = $car->certificate_back_image;
            }

            $car->update([
                'car_category_id' => $request->car_category_id,
                'car_model_id' => $request->car_model_id,
                'color_id' => $request->color_id,
                'registration_no' => $request->registration_no,
                'manufacturing_date' => $request->manufacturing_date,
                'registration_date' => $request->registration_date,
                'fuel_type' => $request->fuel_type,
                'certificate_front_image' => $fileName,
                'certificate_back_image' => $fileName2,
            ]);
    
            return response()->json([
                 "status" => true,
                 "message" => "Car update successfully",
                 "data" => $car,
             ]);

        }
        
    }

    /** 
    * @authenticated
    * @response  {
        "status": true,
        "message": "Car Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "car_category_id": 1,
            "car_model_id": 1,
            "color_id": 1,
            "registration_no": "REG-0000001",
            "registration_date": "2024-01-01",
            "manufacturing_date": "2020-12-12",
            "fuel_type": 1,
            "certificate_front_image": "car_certificate_images/1730884150-5336.jpg",
            "certificate_back_image": "car_certificate_images/1730884150-3796.jpg",
            "date": "2024-11-06",
            "active": 1,
            "created_at": "2024-11-06T09:09:10.000000Z",
            "updated_at": "2024-11-06T09:09:10.000000Z",
            "certificate_front_image_path": "http://localhost/quickcab-api/storage/app/public/car_certificate_images/1730884150-5336.jpg",
            "certificate_back_image_path": "http://localhost/quickcab-api/storage/app/public/car_certificate_images/1730884150-3796.jpg"
        }
    }
    */

    public function carView(Request $request)
    {
        $user = Auth::user();
        $car = Car::with("car_model:id,model_name,image", "car_type:id,image")->where('user_id', $user->id)->first();
        return response()->json([
             "status" => true,
             "message" => "Car Details",
             "data" => $car,
         ]);
    }
}
