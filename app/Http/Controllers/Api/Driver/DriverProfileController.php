<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\BookingReview;
use App\Models\DrivingLicence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;

/**
 * @group  Driver Profile Management
 *
 * APIs for managing Service
 */
class DriverProfileController extends Controller
{
    /** 
     * @authenticated
     * @bodyParam  name string required  Example: John
     * @bodyParam  gender string required  Example: doe
     * @bodyParam  dob string required  Example: 9876543210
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
        $user = Auth::user();

        $validator  =   Validator::make($request->all(), [
            "name"  =>  "required",
            'email' => 'required|regex:/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,4}$/ix|unique:users,email,' . $user->id,
            "gender"  =>  "required|in:Male,Female",
            "dob"  =>  "required|date_format:Y-m-d|before:" . Carbon::now()->subYears(18)->format('Y-m-d'),
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        if ($request->hasFile('image')) {
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->image->getClientOriginalExtension();

            $request->image->storeAs('public/profile_images', $image);
            $imageFileName = 'profile_images/' . $image;
            if (isset($user->image)) {
                @unlink(storage_path('app/public/' . $user->image));
            }
        } else {
            $imageFileName = $user->image;
        }

        if (!is_null($user)) {
            $first_name = '';
            $last_name = null;
            $full_name = explode(" ", $request->name);
            $first_name = $full_name[0];
            if (count($full_name) > 1) {
                $last_name = $full_name[1];
            }
            $user->update([
                'first_name' => $first_name,
                'last_name' => $last_name,
                'name' => $request->name,
                'email' => $request->email,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'image' => @$imageFileName,
            ]);

            $userData = User::find(Auth::user()->id);
            return response()->json([
                "status" => true,
                "message" => 'Profile update successfully',
                "data" => $userData
            ]);
        } else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        }
    }

    /** 
     * @authenticated 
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
        $user = Auth::user();

        $licence = DrivingLicence::where('user_id', $user->id)->first();

        if ($licence) {
            return response()->json([
                "status" => true,
                "message" => 'Licence Details',
                "data" => $licence,
            ]);
        } else {
            return response()->json(["status" => false, "message" => "Not uploaded"]);
        }
    }
    /** 
     * @authenticated 
     * @response  {
    "status": true,
    "message": "Rating Details",
    "data": {
        "review_count": 0,
        "avg_review": 0
    }
}
     */


    public function getRating(Request $request)
    {
        $user = Auth::user();

        $review_count = BookingReview::where('driver_id', $user->id)->count();
        $avg_review = BookingReview::where('driver_id', $user->id)->avg('rating');

        $data['review_count'] = $review_count;
        $data['avg_review'] = round($avg_review, 1);
        return response()->json([
            "status" => true,
            "message" => 'Rating Details',
            "data" => $data,
        ]);
    }
    /** 
     * @authenticated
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
        $user = Auth::user();

        $licence = DrivingLicence::where('user_id', $user->id)->first();

        if ($licence) {
            $validator  =   Validator::make($request->all(), [
                "licence_no"  =>  "required|unique:driving_licences,licence_no," . $licence->id,
                "licence_front_image"  =>  "nullable",
                "licence_back_image"  =>  "nullable",
            ]);
        } else {
            $validator  =   Validator::make($request->all(), [
                "licence_no"  =>  "required|unique:driving_licences,licence_no",
                "licence_front_image"  =>  "required|image",
                "licence_back_image"  =>  "required|image",
            ]);
        }


        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $fileName = null;
        $fileName2 = null;

        if ($request->hasFile('licence_front_image')) {
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->licence_front_image->getClientOriginalExtension();

            $request->licence_front_image->storeAs('public/licence_images', $image);
            $fileName = 'licence_images/' . $image;
            if (isset($licence->licence_front_image)) {
                @unlink(storage_path('app/public/' . $licence->licence_front_image));
            }
        } else {
            $fileName = @$licence->licence_front_image;
        }
        if ($request->hasFile('licence_back_image')) {
            $image = time() . '-' . rand(1000, 9999) . '.' . $request->licence_back_image->getClientOriginalExtension();

            $request->licence_back_image->storeAs('public/licence_images', $image);
            $fileName2 = 'licence_images/' . $image;
            if (isset($licence->licence_back_image)) {
                @unlink(storage_path('app/public/' . $licence->licence_back_image));
            }
        } else {
            $fileName2 = @$licence->licence_back_image;
        }


        if ($user) {
            if ($licence) {

                $licence->update([
                    'licence_no' => $request->licence_no,
                    'licence_front_image' => @$fileName,
                    'licence_back_image' => @$fileName2,
                    'date' => date('Y-m-d'),
                    'active' => 1,
                ]);
            } else {
                DrivingLicence::create([
                    'user_id' => $user->id,
                    'licence_no' => $request->licence_no,
                    'licence_front_image' => @$fileName,
                    'licence_back_image' => @$fileName2,
                    'date' => date('Y-m-d'),
                    'active' => 1,
                ]);
            }

            return response()->json([
                "status" => true,
                "message" => 'Licence upload successfully',
            ]);
        } else {
            return response()->json(["status" => false, "message" => "Whoops! no user found"]);
        }
    }
}
