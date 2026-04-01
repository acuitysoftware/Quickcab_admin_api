<?php

namespace App\Http\Controllers\Api;

use Hash;
use App\Models\User;
use App\Models\BookingReview;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
/**
 * @group  Login Management
 *
 * APIs for managing basic auth functionality
 */
class LoginController extends Controller
{
    /** 
     * @bodyParam phone string required Example: 98765654345
     * @bodyParam password string required Example: 123456
     * @response {
        "status": true,
        "token": "2|5vtM5OFlgrwG2yYMak2s5N0n0dslWrjGw0DNYMYGcef37da5",
        "data": {
            "id": 1,
            "first_name": "Super",
            "last_name": "Admin",
            "name": "Super Admin",
            "email": "admin@gmail.com",
            "email_verified_at": null,
            "phone": "9876545676",
            "image": null,
            "gender": null,
            "dob": null,
            "otp": null,
            "device_token": null,
            "is_verified": 1,
            "active": 1,
            "latitude": null,
            "longitude": null,
            "joining_date": null,
            "created_at": "2024-10-23T05:20:18.000000Z",
            "updated_at": "2024-10-23T05:20:18.000000Z",
            "role_name": "SUPER-ADMIN"
        },
        "message": "Login successfully"
    }
    */
    public function login(Request $request) {

        $validator = Validator::make($request->all(), [
            "phone" =>  "required",
            "password" =>  "required",
        ]);

        if ($validator->errors()->has('phone')){
            return response()->json(['success'=>false ,"message" =>  $validator->errors()->get('phone')[0]]);
        }
        if ($validator->errors()->has('password')){
            return response()->json(['success'=>false ,"message" =>  $validator->errors()->get('password')[0]]);
        }
        

        $user = User::role('CLIENT')->where('phone', $request->phone)->where('is_signup_completed', 1)->where('is_deleted', 0)->first();
        //$user = User::where('phone', $request->email)->orWhere('email', $request->email)->first();

        if(is_null($user)) {
            return response()->json(["status" => false, "message" => "User not found"]);
        }
        $userCheck = User::role('CLIENT')->where('id', $user->id)->where('is_deleted', 0)->first();
        if ($userCheck && $userCheck->active == 0) 
        {
            return response()->json(["status" => false, "message" => "Account not found"]);
        }

        if (Hash::check($request->password, $user->password)) 
        {
            /* if($user->active == 0)
            {
                return response()->json(["status" => false, "message" => "Account not found"]);
            } */
            Auth::login($user, true);
            $user->update([
                'device_token' => $request->device_token,
                'login_status' => 1,
            ]);
            $userData = User::find(Auth::user()->id);
            

            $user       =       $userData;
            $token      =       $user->createToken('token')->plainTextToken;

            return response()->json(["status" => true,  "token" => $token, "data" => $user,"message" => "Login successfully"]);
        }
        else{
            return response()->json(["status" => false, "message" => "Whoops! invalid password"]);
        }

        
    }

    /** 
     * @bodyParam phone string required Example: 98765654345
     * @bodyParam password string required Example: 123456
     * @response {
        "status": true,
        "token": "2|5vtM5OFlgrwG2yYMak2s5N0n0dslWrjGw0DNYMYGcef37da5",
        "data": {
            "id": 1,
            "first_name": "Super",
            "last_name": "Admin",
            "name": "Super Admin",
            "email": "admin@gmail.com",
            "email_verified_at": null,
            "phone": "9876545676",
            "image": null,
            "gender": null,
            "dob": null,
            "otp": null,
            "device_token": null,
            "is_verified": 1,
            "active": 1,
            "latitude": null,
            "longitude": null,
            "joining_date": null,
            "created_at": "2024-10-23T05:20:18.000000Z",
            "updated_at": "2024-10-23T05:20:18.000000Z",
            "role_name": "SUPER-ADMIN"
        },
        "message": "Login successfully"
    }
    */
    public function DriverLogin(Request $request) {

        $validator = Validator::make($request->all(), [
            "phone" =>  "required",
            "password" =>  "required",
        ]);

        if ($validator->errors()->has('phone')){
            return response()->json(['success'=>false ,"message" =>  $validator->errors()->get('phone')[0]]);
        }
        if ($validator->errors()->has('password')){
            return response()->json(['success'=>false ,"message" =>  $validator->errors()->get('password')[0]]);
        }
        

        $user = User::role('DRIVER')->where('phone', $request->phone)->where('is_signup_completed', 1)->where('is_deleted', 0)->first();
        //$user = User::where('phone', $request->email)->orWhere('email', $request->email)->first();

        if(is_null($user)) {
            return response()->json(["status" => false, "message" => "Driver not found"]);
        }
       

        if (Hash::check($request->password, $user->password)) 
        {
            /* if($user->active == 0)
            {
                return response()->json(["status" => false, "message" => "Account not found"]);
            } */
            Auth::login($user, true);
            $user->update([
                'device_token' => $request->device_token,
            ]);
            $userData = User::find(Auth::user()->id);
            

            $user       =       $userData;
            $token      =       $user->createToken('token')->plainTextToken;

            return response()->json(["status" => true,  "token" => $token, "data" => $user,"message" => "Login successfully"]);
        }
        else{
            return response()->json(["status" => false, "message" => "Whoops! invalid password"]);
        }

        
    }

    /** 
    * @authenticated
    * @response  {
    "status": true,
    "message": "logged out succesfully",

    }
    */
    public function loggedOut(Request $request) 
    {
        $user= Auth::user();
        if($user)
        {
            $user->tokens()->delete();

            $user->update([
                'device_token' =>  null,
                'login_status' => 0,
            ]);

            return response()->json(["status" => true, "message" => "logged out succesfully"]);
        }
        else {
            return response()->json(["status" => false, "message" => "User not found"]);
        }
    }

    /** 
    * @authenticated
    * @response  {
        "status": true,
        "message": "Admin Dashboard",
        "data": {
            "total_users": 0,
            "total_drivers": 0,
            "total_rides": 0,
            "total_cancelled_rides": 0,
            "total_vehical_types": 0,
            "total_revenue": 0,
            "total_running_rides": 0,
            "total_completed_rides": 0,
            "rides": []
        }
    }
    */
    public function adminDashboard()
    {
        $data['total_users']= 0;
        $data['total_drivers']= 0;
        $data['total_rides']= 0;
        $data['total_cancelled_rides']= 0;
        $data['total_vehical_types']= 0;
        $data['total_revenue']= 0;
        $data['total_running_rides']= 0;
        $data['total_completed_rides']= 0;
        $data['rides']= [];

        return response()->json([
            'status' => true,
            'message' => 'Admin Dashboard',
            'data' => $data,
        ]);
    }

    /** 
     * @authenticated
     * @response  {
        "status": true,
        "message": "Profile update successfully",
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
    * @response  401 {
    *   "message": "Unauthenticated."
    *}
    */
    public function getProfile() 
    {
        $user = User::find(Auth::user()->id);
        if(!is_null($user)) { 
            $latest_trip = null;
            $driver_rating = BookingReview::where('driver_id', $user->id)->avg('rating');
            $trip_count = BookingReview::where('driver_id', $user->id)->count();
            $count = Booking::where('user_id', $user->id)->whereIn('status',[1,2,3])->count();
            $onging_trip_id = Booking::where('user_id', $user->id)->whereIn('status',[1,2,3])->latest()->first();
            if($user->is_ongoing_trip =="1"){

                $latest_trip = Booking::where('user_id', $user->id)->whereIn('status',[1,2,3,4])->latest()->first();
            }
            $isOngingTrip = false;
            if($count>0){
                
                $isOngingTrip = true;
            }
            $last_booking = null;
            $booking['driver_rating'] = $driver_rating;
             $latest_booking = Booking::where('user_id', $user->id)->whereIn('status',[4])->latest()->first();
             if($latest_booking){
                $is_reviewed = BookingReview::where(['user_id'=> $user->id, 'booking_id' => $latest_booking->id])->first();
                if(is_null($is_reviewed)){
                    $last_booking = $latest_booking;
                }
             }
            return response()->json([
                "status" => true, 
                "message" => 'My Profile', 
                "data" => $user,
                "driver_rating" => $driver_rating,
                "trip_count" => $trip_count,
                "isOngingTrip" => $isOngingTrip,
                "onging_trip_id" => $onging_trip_id,
                "latest_trip" => $latest_trip,
                "last_booking" => $last_booking,
            ]);
        }

        else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        }        
    }
    /** 
     * @authenticated
     * @response  {
        "status": true,
        "message": "Account Deleted successfully",
        
    }
    * @response  401 {
    *   "message": "Unauthenticated."
    *}
    */
    public function deleteAccount() 
    {
        $user = User::with('user_bookings','bookings')->find(Auth::user()->id);
        if(!is_null($user)) { 
            if (count($user->user_bookings)) {
                foreach ($user->user_bookings as $booking) {
                    $booking->update(['user_id' => null]);
                }
            }
            if (count($user->bookings)) {
                foreach ($user->bookings as $booking) {
                    $booking->update(['user_id' => null]);
                }
            }
            $user->delete();
            return response()->json([
                "status" => true, 
                "message" => 'Account Deleted successfully', 
            ]);
        }

        else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        }        
    }
}
