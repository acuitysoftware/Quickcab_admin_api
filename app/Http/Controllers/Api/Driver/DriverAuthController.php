<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Car;
use App\Models\DriverLastLocation;
use App\Models\DriverLocationTrack;
use Mail;
use Hash;
use App\Mail\OtpSendMail;
use App\Livewire\Traits\SendMessage;
/**
 * @group  Driver Auth Management
 *
 * APIs for managing basic Driver Auth
 */
class DriverAuthController extends Controller
{
    use SendMessage;
    /** 
     * @bodyParam email string required Example: user@user.com
     * @response  {
        "status": true,
        "message": "OTP send successfully",
        "data": "animeshmondal832@gmail.com"
    }
     */

    public function sendEmailOtp(Request $request)
    {
        if (is_numeric($request->email)) {
            $validator = Validator::make($request->all(), [
                'email' => 'required|digits:10',
            ], ['email.digits' => 'Enter valid phone number']);
        } else {
            $validator = Validator::make($request->all(), array(
                'email' => 'required|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix',
            ));
        }
     

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        if (is_numeric($request->email)) {
            $user = User::where(['phone' => $request->email, 'is_signup_completed' => 1])->first();

            if (is_null($user)) {
                $otp = null;
                $otp = rand(10000, 99999);
                

                $user = User::updateOrCreate([
                    'phone' => $request->email,
                ], [
                    'login_status' => 0,
                    'otp' => $otp,
                ]);
                $phone_no = $user->phone;
                $template_id = "1707173875386140557";
                $message = "Dear user, your One Time Password for Quick Cab is ".$otp.". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
                
                $response = $this->SendOtp($phone_no, $template_id,$message);
                    dd($response);
                return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->email]);
            }
            return response()->json(["status" => false, "message" => "This phone no already registered"]);
        }
        else{

            $user = User::where(['email' => $request->email, 'is_signup_completed' => 1])->first();

            if (is_null($user)) {
                $otp = null;
                $otp = rand(10000, 99999);


                $user = User::updateOrCreate([
                    'email' => $request->email,
                ], [
                    'login_status' => 0,
                    'otp' => $otp,
                ]);
                $mailDetails['id'] = $user->id;
                $mailDetails['message'] = 'Your OTP is : ' . $otp;
                $mailDetails['subject'] = "Otp Send Mail";
                $mailDetails['otp'] = $otp;
                Mail::to($user->email)->send(new OtpSendMail($mailDetails));

                return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->email]);
            }
            return response()->json(["status" => false, "message" => "This email already registered"]);
        }
    }

    /** 
     * @bodyParam email string required Example: user@user.com
     * @bodyParam otp string required Example: 123456
     * @response  {
        "status": true,
        "message": "Your mail verification successfully",
        "data": "animeshmondal832@gmail.com"
    }
     */

    public function emailOtpVerify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "email" =>  "required|email|exists:users",
            "otp" =>  "required|digits:5",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = User::where(['email' => $request->email, 'otp' => $request->otp, 'is_signup_completed' => 0])->first();

        if ($user) {
            $user->update([
                'otp' => null,
                'is_verified' => 1
            ]);

            return response()->json([
                "status" => true,
                "message" => "Your mail verification successfully",
                'data' => $request->email
            ]);
        }
        return response()->json(["status" => false, "message" => "Invalid OTP"]);
    }

    /** 
     * @bodyParam phone string required Example: 9876543432
     * @response  {
        "status": true,
        "message": "OTP send successfully",
        "data": "animeshmondal832@gmail.com"
    }
     */

     public function sendPhoneOtp(Request $request)
     {
             $validator = Validator::make($request->all(), [
                 'phone' => 'required|digits:10',
             ], ['phone.digits' => 'Enter valid phone number']);
         
      
 
         if ($validator->fails()) {
             $errors = $validator->errors()->all();
             foreach ($errors as $error)
                 return response()->json(['status' => false, "message" =>  $error]);
         }
 
         
             $user = User::where(['phone' => $request->phone, 'is_signup_completed' => 1])->first();
             if (is_null($user)) {
                 $otp = null;
                 $otp = rand(10000, 99999);
                 
 
                 $user = User::updateOrCreate([
                     'phone' => $request->phone,
                 ], [
                     'login_status' => 0,
                     'otp' => $otp,
                     'active' => 0,
                 ]);
                 $phone_no = $user->phone;
                 $template_id = "1707173875386140557";
                 $message = "Dear user, your One Time Password for Quick Cab is ".$otp.". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
                 
                 $response = $this->SendOtp($phone_no, $template_id,$message);
                 return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->phone,'otp' => $otp]);
                 /* if($response)
                 {
                     return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->phone]);

                 }
                 return response()->json(["status" => false, "message" => "Something went wrong"]); */
             }
             return response()->json(["status" => false, "message" => "This phone no already registered"]);
         
         
     }
 
     /** 
      * @bodyParam phone string required Example: 9876543432
      * @bodyParam otp string required Example: 123456
      * @response  {
         "status": true,
         "message": "Your mail verification successfully",
         "data": "animeshmondal832@gmail.com"
     }
      */
 
     public function phoneOtpVerify(Request $request)
     {
         $validator = Validator::make($request->all(), [
             "phone" =>  "required|digits:10|exists:users",
             "otp" =>  "required|digits:5",
         ]);
 
         if ($validator->fails()) {
             $errors = $validator->errors()->all();
             foreach ($errors as $error)
                 return response()->json(['status' => false, "message" =>  $error]);
         }
 
         $user = User::where(['phone' => $request->phone, 'otp' => $request->otp, 'is_signup_completed' => 0])->first();
 
         if ($user) {
             $user->update([
                 'otp' => null,
                 'is_verified' => 1
             ]);
 
             return response()->json([
                 "status" => true,
                 "message" => "OTP verify successfully",
                 'data' => $request->phone
             ]);
         }
         return response()->json(["status" => false, "message" => "Invalid OTP"]);
     }
     /**
      * @response  {
         "status": true,
         "message": "Online",
     }
      */
 
     public function checkLoginStatus(Request $request)
     {
        
 
         $user = Auth::user();
 
         if( $user){

             if ($user->login_status == "0") {
     
                return response()->json(["status" => false, "message" => "Offline"]);
             }
             return response()->json([
                "status" => true,
                "message" => "Online",
            ]);
         }
         else{
            return response()->json(["status" => false, "message" => "Driver not found"]);
         }
        
     }
     /**
      *   @bodyParam  status string required  Example: 
      * @response  {
         "status": true,
         "message": "Online",
     }
      */
 
     public function changeLoginStatus(Request $request)
     {
        $validator = Validator::make($request->all(), [
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }
        $driver = Auth::user();

        if($driver->active == "0"){
            return response()->json([
                "status" => false,
                "message" => "Your account not verified by admin",
            ]);
        }
        $car = Car::where('user_id', $driver->id)->first();

        if (is_null($car)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your car details",
            ]);
        }
        $data = DriverLocationTrack::where([
            'driver_id' => $driver->id
        ])->latest()->first();
        if($data){
            $data->update(['status' => $request->status]);
        }
        $last_location = DriverLastLocation::where([
            'driver_id' => $driver->id
        ])->first();
        if($last_location){
            $last_location->update(['status' => $request->status]);
        }
        $driver->update(['login_status' => $request->status]);

        return response()->json([
            "status" => true,
            "message" => "Login status update successfully",
        ]);
        
     }

    /** 
     * @bodyParam  name string required  Example: John Dow
     * @bodyParam  email string required  Example: John@gmail.com
     * @bodyParam  phone string required  Example: 9876543210
     * @bodyParam  password string required  Example: 123456
     * @response  {
        "status": true,
        "message": "Your account is ready to use. You will be redirected to the Home Page in a few seconds.",
        "data": {
            "id": 2,
            "first_name": "John",
            "last_name": "Dow",
            "name": "John Dow",
            "email": "animeshmondal832@gmail.com",
            "email_verified_at": null,
            "phone": "9126101003",
            "image": null,
            "gender": null,
            "dob": null,
            "otp": null,
            "device_token": null,
            "is_verified": 1,
            "active": 1,
            "latitude": null,
            "longitude": null,
            "joining_date": "2024-10-30",
            "is_signup_completed": 1,
            "created_at": "2024-10-30T08:58:40.000000Z",
            "updated_at": "2024-10-30T09:19:19.000000Z",
            "role_name": "DRIVER"
        }
    }
     */
    public function register(Request $request)
    {
        $validator  =   Validator::make($request->all(), [
            "name"  =>  "required",
            "password"  =>  "required",
            "email"  =>  "nullable|unique:users,email",
            "phone"  =>  "required|digits:10",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

       // $user = User::where('email', $request->email)->where('is_signup_completed', 0)->first();
        $user = User::where('phone', $request->phone)->where('is_signup_completed', 0)->first();
        if ($user) {
            if ($user->is_verified == "0") {
                return response()->json(['status' => false, "message" => "Please verify your phone no"]);
            }
            $first_name = '';
            $last_name = null;
            $full_name = explode(" ", $request->name);
            $first_name = $full_name[0];
            if (count($full_name) > 1) {
                $last_name = $full_name[1];
            }
            $user->update([
                'name' => $request->name,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'is_signup_completed' => 1,
                'active' => 0,
                'joining_date' => date('Y-m-d'),
            ]);

            $user = User::find($user->id);
            $user->assignRole('DRIVER');

            return response()->json([
                "status" => true,
                "message" => "Your account is ready to use. You will be redirected to the Home Page in a few seconds.",
                "data" => $user,
            ]);
        } else {

            return response()->json(["status" => false, "message" => "Registration failed!"]);
        }
    }
}
