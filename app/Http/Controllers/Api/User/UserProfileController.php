<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;
/**
 * @group  User Profile Management
 *
 * APIs for managing User
 */
class UserProfileController extends Controller
{
    /** 
    * @authenticated
    * @bodyParam  name string required  Example: John
    * @bodyParam  image file  Example:  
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
    */


    public function updateProfile(Request $request) 
    {
        $user= Auth::user();

        $validator  =   Validator::make($request->all(), [
            "name"  =>  "required",
            'email' => 'required|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix|unique:users,email,'.$user->id,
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
                'email' => @$request->email,
                'image' => @$imageFileName,
            ]);

            $userData = User::find(Auth::user()->id);
            return response()->json([
                "status" => true, 
                "message" => 'Profile update successfully', 
                "data" => $userData
            ]);
        }
        else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        }        
    }
}
