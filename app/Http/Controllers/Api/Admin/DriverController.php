<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Car;
use App\Models\DrivingLicence;
use DB;
use Carbon\Carbon;
/**
 * @group  Super Admin Driver Management
 *
 * APIs for managing basic Driver
 */
class DriverController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam search_name string Example: 700010
    * @bodyParam form_date string Example: 2024-12-12
    * @bodyParam to_date string Example: 2024-12-12
     * @response  {
        "status": true,
        "message": "Driver List",
        "data": [
            {
                "id": 2,
                "name": "John Dow",
                "email": "animeshmondal832@gmail.com",
                "phone": "9126101003",
                "active": 1,
                "joining_date": "2024-10-30",
                "image_path": "http://localhost/quickcab-api/storage/app/public/profile_images/1730283411-2958.jpg",
                "rating": "0.00",
                "login_status": "Online"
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


        $query = User::role('DRIVER')->orderBy('id', 'desc');

        if($request->search_name)
        {
            $query->where(function($q) use($request){
                $q->where('name',  'like', '%' . $request->search_name . '%')->orWhere('email',  'like', '%' . $request->search_name . '%')->orWhere('phone',  'like', '%' . $request->search_name . '%');
            });
        }
        if($request->form_date)
        {
            $date['form_date'] = $request->form_date;
            $query->where(DB::raw("DATE(joining_date)"),'>=',date('Y-m-d',strtotime($date['form_date'])));
        }
        if($request->to_date)
        {
            $date['to_date'] = $request->to_date;
            $query->where(DB::raw("DATE(joining_date)"),'<=',date('Y-m-d',strtotime($date['to_date'])));
        }

        $total_count = $query->count();
        $drivers = $query->offset($offset)->limit($limit)->get();

        $data = $drivers->map(function ($driver) {
            
            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'active' => $driver->active,
                'joining_date' => $driver->joining_date,
                'image_path' => $driver->image_path,
                'rating' => "0.00",
                'login_status' => "Online",
            ];
        });
        return response()->json([
             "status" => true,
             "message" => "Driver List",
             "data" => $data,
             "total_count" => $total_count
         ]);
    }
    
   

    

    /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 1
	* @response  {
        "status": true,
        "message": "Driver View",
        "data": {
            "id": 2,
            "first_name": "John",
            "last_name": "Dow",
            "name": "John Dow",
            "email": "animeshmondal832@gmail.com",
            "email_verified_at": null,
            "phone": "9126101003",
            "image": "profile_images/1730283411-2958.jpg",
            "gender": "Male",
            "dob": "2000-12-10",
            "otp": null,
            "device_token": null,
            "is_verified": 1,
            "active": 1,
            "latitude": null,
            "longitude": null,
            "joining_date": "2024-10-30",
            "is_signup_completed": 1,
            "created_at": "2024-10-30T08:58:40.000000Z",
            "updated_at": "2024-10-30T10:16:51.000000Z",
            "role_name": "DRIVER",
            "image_path": "http://localhost/quickcab-api/storage/app/public/profile_images/1730283411-2958.jpg"
        }
    }
	 */
    public function view(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
        ]);

        if ($validator->errors()->has('user_id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('user_id')[0]]);
        }
        $driver = User::role('DRIVER')->where('id',$request->user_id)->first();

        if($driver)
        {
            return response()->json([
                "status" => true,
                "message" => "Driver View",
                "data" => $driver
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Driver not found",
        ]);
    }

     /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 1
    * @bodyParam  name string required  Example: John
    * @bodyParam  gender string required  Example: doe
    * @bodyParam  dob string required  Example: 9876543210
    * @bodyParam  active string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Driver Profile update successfully"
    }
	 */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
        ]);
        
        if ($validator->errors()->has('user_id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('user_id')[0]]);
        }
        
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();


        $validator  =   Validator::make($request->all(), [
            "name"  =>  "required",
            "gender"  =>  "required|in:Male,Female",
            "active"  =>  "required|in:1,0",
            "dob"  =>  "required|date_format:Y-m-d|before:" . Carbon::now()->subYears(18)->format('Y-m-d'),
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        if($request->hasFile('image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension(); 
            
            $request->image->storeAs('public/profile_images',$image);
            $imageFileName = 'profile_images/'.$image;
            if(isset($user->image))
            {
                @unlink(storage_path('app/public/' .$user->image));
            }
            
        }else{
            $imageFileName = $user->image;
        }
        
        if(!is_null($user)) 
        { 
            $first_name = '';
            $last_name = null;
            $full_name = explode(" ",$request->name);
            $first_name = $full_name[0];
            if(count($full_name)>1)
            {
                $last_name = $full_name[1];
            }
            $user->update([
                'first_name' => $first_name,
                'last_name' => $last_name,
                'name' => $request->name,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'active' => $request->active,
                'image' => @$imageFileName,
            ]);

            $userData = User::find(Auth::user()->id);
            return response()->json([
                "status" => true, 
                "message" => 'Driver Profile update successfully', 
                "data" => $userData
            ]);
        }
        else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        } 
    }

    
    /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 2
    * @bodyParam  status string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Driver status changed successfully",
    }
	 */
    public function changeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();

        if($user)
        {
            $user->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Driver status changed successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Driver not found",
            ]);
        }
    }

    /** 
    * @authenticated 
    * @bodyParam  user_id string required  Example: 1
    * @response  {
        "status": true,
        "message": "Licence Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "licence_no": "DL-1420110012345",
            "licence_front_image": "licence_images/1730287528-4604.jpg",
            "licence_back_image": "licence_images/1730287528-8937.jpg",
            "date": "2024-10-30",
            "active": 0,
            "created_at": "2024-10-30T11:25:28.000000Z",
            "updated_at": "2024-10-30T11:25:28.000000Z",
            "licence_front_image_path": "http://localhost/quickcab-api/storage/app/public/licence_images/1730287528-4604.jpg",
            "licence_back_image_path": "http://localhost/quickcab-api/storage/app/public/licence_images/1730287528-8937.jpg"
        }
    }
    */


    public function getDrivingLicence(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
        ]);

        if ($validator->errors()->has('user_id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('user_id')[0]]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        if(is_null($user))
        {
            return response()->json(["status" => false, "message" => "Driver not found"]);
        }
        $licence = DrivingLicence::where('user_id', $user->id)->first();
        
        if($licence)
        {
            return response()->json([
                "status" => true, 
                "message" => 'Licence Details', 
                "data" => $licence, 
            ]);
        }
        else {
            return response()->json(["status" => false, "message" => "Not uploaded"]);
        }        
    }
    /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 1
    * @bodyParam  name string required  Example: John
    * @bodyParam  licence_front_image file required  Example:  
    * @bodyParam  licence_back_image file required  Example:  
    * @response  {
        "status": true,
        "message": "Licence upload successfully"
    }
    */


    public function updateDrivingLicence(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
        ]);

        if ($validator->errors()->has('user_id')){
            return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('user_id')[0]]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        if(is_null($user))
        {
            return response()->json(["status" => false, "message" => "Driver not found"]);
        }

        $licence = DrivingLicence::where('user_id', $user->id)->first();
        if(is_null($licence))
        {
            return response()->json(["status" => false, "message" => "Licence not uploaded"]);
        }
        
        $validator  =   Validator::make($request->all(), [
            "licence_no"  =>  "required|unique:driving_licences,licence_no,".$licence->id,
            "licence_front_image"  =>  "nullable",
            "licence_back_image"  =>  "nullable",
            "active" =>  "required",
        ]);
        

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        $fileName = null;
        $fileName2 = null;

        if($request->hasFile('licence_front_image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->licence_front_image->getClientOriginalExtension(); 
            
            $request->licence_front_image->storeAs('public/licence_images',$image);
            $fileName = 'licence_images/'.$image;
            if(isset($licence->licence_front_image))
            {
                @unlink(storage_path('app/public/' .$licence->licence_front_image));
            }
            
        }else{
            $fileName = @$licence->licence_front_image;
        }
        if($request->hasFile('licence_back_image')){
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->licence_back_image->getClientOriginalExtension(); 
            
            $request->licence_back_image->storeAs('public/licence_images',$image);
            $fileName2 = 'licence_images/'.$image;
            if(isset($licence->licence_back_image))
            {
                @unlink(storage_path('app/public/' .$licence->licence_back_image));
            }
            
        }else{
            $fileName2 = @$licence->licence_back_image;
        }

        $licence->update([
            'licence_no' => $request->licence_no,
            'active' => $request->active,
            'licence_front_image' => @$fileName,
            'licence_back_image' => @$fileName2,
        ]);
        
        
        return response()->json([
            "status" => true, 
            "message" => 'Licence update successfully', 
        ]);       
    }

    /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 2
    * @bodyParam  status string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Driving licence status changed successfully",
    }
	 */
    public function drivingLicenceChangeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
     
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();

        if($user)
        {
            $licence = DrivingLicence::where('user_id', $user->id)->first();
            if(is_null($licence))
            {
                return response()->json(["status" => false, "message" => "Licence not uploaded"]);
            }
            $licence->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Driving licence status changed successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Driver not found",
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

    public function carList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        $cars = Car::where('user_id', $user->id)->get();
        return response()->json([
             "status" => true,
             "message" => "Car List",
             "data" => $cars,
         ]);
    }

    /** 
    * @authenticated
    *   @bodyParam  car_id string required  Example: 1
    *   @bodyParam  user_id string required  Example: 1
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
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
            "car_id" =>  "required|exists:cars,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        $car = Car::where('id', $request->car_id)->where('user_id', $user->id)->first();
        if($car)
        {

            return response()->json([
                 "status" => true,
                 "message" => "Driver Car Details",
                 "data" => $car,
             ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Car not found",
            ]);  
        }
    }

    /** 
    * @authenticated
    * @bodyParam  user_id string required  Example: 1
    * @bodyParam  car_id string required  Example: 1
    * @bodyParam  car_category_id string required  Example: 1
    * @bodyParam  car_model_id string required  Example: 1
    * @bodyParam  color_id string required  Example: 1
    * @bodyParam  registration_no string required  Example: 
    * @bodyParam  registration_date string required  Example: 
    * @bodyParam  manufacturing_date string required  Example: 
    * @bodyParam  fuel_type string required  Example: 1=>Petrol/2=>Diesel,3=>EV
    * @bodyParam  certificate_front_image file required  Example: 
    * @bodyParam  certificate_back_image file required  Example: 
    * @response  {
        "status": true,
        "message": "Car update successfully",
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

    public function carUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
            "car_id" =>  "required|exists:cars,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        $car = Car::where('id', $request->car_id)->where('user_id', $user->id)->first();
        if(is_null($car))
        {
            return response()->json([
                 "status" => false,
                 "message" => "Car not found",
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
    * @bodyParam  user_id string required  Example: 2
    * @bodyParam  car_id string required  Example: 2
    * @bodyParam  status string required  Example: 0/1
	* @response  {
        "status": true,
        "message": "Driving licence status changed successfully",
    }
	 */
    public function carChangeStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "user_id" =>  "required|exists:users,id",
            "car_id" =>  "required|exists:cars,id",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        $user = User::role('DRIVER')->where('id',$request->user_id)->first();
        $car = Car::where('id', $request->car_id)->where('user_id', $user->id)->first();
        if(is_null($car))
        {
            return response()->json([
                 "status" => false,
                 "message" => "Car not found",
             ]);
        }
     

        if($user)
        {
            
            $car->update(['active' => $request->status]);

            return response()->json([
                "status" => true,
                "message" => "Car status changed successfully",
            ]);
        }
        else{
            return response()->json([
                "status" => false,
                "message" => "Driver not found",
            ]);
        }
    }
}
