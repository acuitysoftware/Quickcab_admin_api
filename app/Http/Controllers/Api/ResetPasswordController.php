<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mail;
use DB;
use Hash;
use Auth;
use Str;
use Session;
use Validator;
use Carbon\Carbon;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use App\Livewire\Traits\SendMessage;

/**
 * @group  Reset Password Management
 *
 * APIs for managing reset password
 */
class ResetPasswordController extends Controller
{
    use SendMessage;
     /** 
    * @authenticated
     * @bodyParam  old_password string required  Example: 123456
     * @bodyParam  password string required  Example: 12345678
     * @bodyParam  password_confirmation string required  Example: 12345678
     * @response  {
        "status": true,
        "message": "Password changed successfully"
    }
     */

     public function changePassword(Request $request)
     {
         $user = Auth::user();
         $validator = Validator::make($request->all(), [
             'old_password' => 'required|min:6',
             'password' => 'required|min:6|confirmed',
             'password_confirmation' => 'required|min:6',
         ]);
 
         if ($validator->errors()->has('old_password')){
             return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('old_password')[0]]);
         }
         if ($validator->errors()->has('password')){
             return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('password')[0]]);
         }
         if ($validator->errors()->has('password_confirmation')){
             return response()->json(['status'=>false ,"message" =>  $validator->errors()->get('password_confirmation')[0]]);
         }
         
         if (Hash::check($request->old_password, $user->password)) {
             $user->password = $request->password;
             $user->save();
 
 
             return response()->json([
                 'status'=>true,
                 'message'=>'Password changed successfully' ,
             ]);
 
         } else {
             return response()->json([
                 'status'=>false ,
                 'message'=>'Invalid old password' ,
             ]);
         }       
     }

     /** 
     * @bodyParam phone string required Example: user@user.com
     * @response  {
        "status": false,
        "message": "Reset mail send. Please check your phone"
    }
    */
    public function forgotPassword(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'digits:10', 'max:255','exists:users,phone'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        

        $user = User::where('phone', $request->phone)->first();
        if(is_null($user))
        {

            return response()->json([
                'status'=>false ,
                'message'=>'Phone no not found! Please try again' ,
            ]);
        }

        $otp = rand(10000, 99999);
            
        DB::table('password_reset_tokens')->where('email', $request->phone)->delete();

        DB::table('password_reset_tokens')->insert([
            'email' => $request->phone,
            'token' => $otp,
            'created_at' => Carbon::now()
        ]);
            
        /* $data['name'] = $user->full_name;
        $data['email'] = $user->email;
        $data['id'] = $user->id;
        $data['type'] = 'App';
        $data['otp'] = $otp;
        Mail::to($user->email)->send(new ForgotPasswordMail($data)); */
        $phone_no = $user->phone;
        $template_id = "1707173875386140557";
        $message = "Dear user, your One Time Password for Quick Cab is ".$otp.". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
        
        $response = $this->SendOtp($phone_no, $template_id,$message);
        //dd($response);
        return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->phone,'otp' => $otp]);
        /* if($response)
        {

            return response()->json(["status" => true, "message" => "OTP send successfully", 'data' => $request->phone]);
        }
        return response()->json(["status" => false, "message" => "Something went wrong"]); */
       
    }

    /** 
     * @bodyParam phone string required Example: user@user.com
     * @bodyParam otp string required Example: 123456
     * @response  {
        "status": true,
        "message": "Check successfully"
    }
    */
    public function checkOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'max:255','exists:users,phone'],
            'otp' => ['required', 'min:5'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }
        
        $user = User::where('phone', $request->phone)->first();
        $userData = DB::table('password_reset_tokens')->where('email', $request->phone)->where('token', $request->otp)->first();
        if($userData)
        {
            DB::table('password_reset_tokens')->where('email', $request->phone)->delete();

            return response()->json([
                'status'=>true,
                'message'=>'Check successfully',
                'data' => $request->phone
            ]);
        }
        return response()->json([
            'status'=>false ,
            'message'=>'Phone or OTP not match! Please try again' ,
        ]);
    }

    /** 
     * @bodyParam phone string required Example: user@user.com
     * @bodyParam password string required Example: 123456
     * @bodyParam password_confirmation string required Example: 123456
     * @response  {
        "status": true,
        "message": "Password changed successfully"
    }
    */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'digits:10', 'max:255','exists:users,phone'],
            'password' => ['required', 'min:6','confirmed'],
            'password_confirmation' => ['required', 'min:6'],
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach($errors as $error)
                return response()->json(['status'=>false, "message" =>  $error]);
        }

        $user = User::where('phone', $request->phone)->first();
        if(is_null($user))
        {
            return response()->json([
                'status'=>true,
                'message'=>'Phone no not found! Please try again' ,
            ]);
        }
        $user->update(['password' =>$request->password]);
        DB::table('password_reset_tokens')->where('email', $request->phone)->delete();

        return response()->json([
                'status'=>true,
                'message'=>'Password changed successfully' ,
            ]);
    }
}
