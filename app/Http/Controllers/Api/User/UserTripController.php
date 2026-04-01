<?php

namespace App\Http\Controllers\Api\User;

use DB;
use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarCategoryPrice;
use App\Models\UserLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\DriverLocationTrack;
use App\Models\CarCategory;
use App\Models\BookingReview;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use App\Livewire\Traits\UserNotification;
use App\Livewire\Traits\UserNotificationWithData;
use App\Livewire\Traits\DriverNewBookingNotification;
use App\Models\BookingCarAsign;
use App\Models\CarModel;
use App\Models\DriverLastLocation;
use App\Models\DriverLoginTrack;
use App\Models\Setting;
use App\Models\SubCategory;
use Illuminate\Database\Eloquent\Model;

/**
 * @group  User Trip Management
 *
 * APIs for managing Service
 */
class UserTripController extends Controller
{
    use UserNotification, UserNotificationWithData, DriverNewBookingNotification;
    /** 
     * @authenticated
     *   @bodyParam  pickup_location string required  Example: 
     *   @bodyParam  pickup_latitude string required  Example: 
     *   @bodyParam  pickup_longitude string required  Example: 
     *   @bodyParam  drop_location string required  Example: 
     *   @bodyParam  drop_latitude string required  Example: 
     *   @bodyParam  drop_longitude string required  Example: 
     *   @bodyParam  distance string required  Example: 
     *   @bodyParam  distance_in_text string required  Example: 
     *   @bodyParam  trip_time string required  Example: 
     *   @bodyParam  trip_type string required  Example: 
     * @response  {
        "status": true,
        "message": "Location update successfully"
    }
     */

    public function tripLocationSet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "pickup_location" =>  "required",
            "pickup_latitude" =>  "required|numeric",
            "pickup_longitude" =>  "required|numeric",
            "drop_location" =>  "required",
            "drop_latitude" =>  "required|numeric",
            "drop_longitude" =>  "required|numeric",
            "distance" =>  "required|numeric",
            "distance_in_text" =>  "required",
            "trip_time" =>  "required",
            "trip_type" =>  "required|in:1,2",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }
        $user = Auth::user();

        UserLocation::where('user_id', $user->id)->delete();

        UserLocation::create([
            'user_id' => $user->id,
            'trip_type' => $request->trip_type,
            'pickup_location' => $request->pickup_location,
            'pickup_latitude' => $request->pickup_latitude,
            'pickup_longitude' => $request->pickup_longitude,
            'drop_location' => $request->drop_location,
            'drop_latitude' => $request->drop_latitude,
            'drop_longitude' => $request->drop_longitude,
            'distance' => $request->distance,
            'distance_in_text' => $request->distance_in_text,
            'trip_time' => $request->trip_time,
            'date' => date('Y-m-d'),
        ]);


        return response()->json([
            "status" => true,
            "message" => "Location update successfully",
            "data" => $request->all()
        ]);
    }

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

    public function getTransportType(Request $request)
    {
        $categories = CarCategory::select('id', 'name', 'image', 'active')->where('active', 1)->orderBy('id', 'asc')->get();
        return response()->json([
            "status" => true,
            "message" => "All Transport Type List",
            "data" => $categories,
        ]);
    }

    /** 
     * @authenticated
     *   @bodyParam  car_category_id string required  Example: 
     * @response  {
            "status": true,
            "message": "Car List",
            "data": [
                {
                    "id": 1,
                    "driver_id": 3,
                    "model_name": "model 1",
                    "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
                    "distance": 3000,
                    "total_price": 30
                }
            ]
        }
     */

    public function getCars(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_category_id" =>  "required|exists:car_categories,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;
        $radius = 20; //KM
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $on_trip_driver_ids = Booking::whereIn('status', [2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();
        $driver_ids = DriverLocationTrack::select('id', 'driver_id', 'latitude', 'longitude', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->where('date_time', '>', $current_date_time)->having('distance', '<', $radius)->pluck('driver_id')->toArray();

        // dd($driver_ids);

        $cars = Car::with('car_model')->whereIn('user_id', $driver_ids)->where('active', 1)->get();

        $data = $cars->map(function ($car) use ($user_location, $current_time) {
            $total_price = 0;
            $car_price = CarCategoryPrice::where('car_category_id', $car->car_category_id)->Where('start_time', '<=', $current_time)->Where('end_time', '>=', $current_time)->first();
            $last_location = DriverLocationTrack::where('driver_id', $car->user_id)->latest()->first();
            if ($car_price) {
                $total_price = ((float)$user_location->distance * $car_price->price_per_km);
                if ($total_price < $car_price->base_price) {
                    $total_price = $car_price->base_price;
                }
                $total_price = round($total_price);
                $from_address = $user_location->pickup_latitude . ", " . $user_location->pickup_longitude;
                $to_address = $last_location->latitude . ", " . $last_location->longitude;
                $get_distance_data = $this->getDistance($from_address, $to_address);
                $total_distance = 0;
                $total_time = 0;
                if (isset($get_distance_data['distance'])) {

                    $total_distance = $get_distance_data['distance'];
                    $total_time = $get_distance_data['duration'];
                }
                return [
                    'id' => $car->id,
                    'driver_id' => $car->user_id,
                    'model_name' => $car->car_model->model_name,
                    'image_path' => $car->car_model->image_path,
                    'distance' => $total_distance,
                    'time' => $total_time,
                    'total_price' => round($total_price),
                ];
            }
        });

        return response()->json([
            "status" => true,
            "message" => "Car List",
            "data" => $data
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  car_category_id string required  Example: 
     * @response  {
            "status": true,
            "message": "Car List",
            "data": [
                {
                    "id": 1,
                    "driver_id": 3,
                    "model_name": "model 1",
                    "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
                    "distance": 3000,
                    "total_price": 30
                }
            ]
        }
     */

    public function getCarModels(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_category_id" =>  "required|exists:car_categories,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $time = '2025-01-01 ' . date('H:i:s');
        $search_date_time = date('Y-m-d H:i:s', strtotime($time));
        $car_price = CarCategoryPrice::where('car_category_id', $request->car_category_id)->WhereRaw(
            'TIMESTAMP(`start_date`,`start_time`) <= ?',
            $search_date_time
        )->WhereRaw(
            'TIMESTAMP(`end_date`,`end_time`) >= ?',
            $search_date_time
        )->first();
        if (is_null($car_price)) {
            return response()->json([
                "status" => true,
                "message" => "Car Model List",
                "data" => []
            ]);
        }
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        //$current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;
        $radius = 20; //KM
        $today = date('Y-m-d');
        $current_time = date('Y-m-d 01:00:00');

        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();



        $driver_ids = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->get();

        //->where('date',  $today)


        $last_location = null;
        $car_count = count($driver_ids);
        $ids = [];
        if (count($driver_ids)) {
            foreach ($driver_ids as $key => $id) {
                if ($key == 0) {
                    $last_location = DriverLastLocation::where('driver_id', $id->driver_id)->first();
                }
                $ids[$key] = $id->driver_id;
            }
        }


        $model_ids = Car::whereIn('user_id', $ids)->pluck('car_model_id')->toArray();

        $models = CarModel::where('car_category_id', $request->car_category_id)->whereIn('id', $model_ids)->get();

        $total_distance = 0;

        //$cars = Car::with('car_model')->whereIn('user_id', $driver_ids)->where('active', 1)->get();
        //dd(array_unique($driver_ids));
        $data = $models->map(function ($model) use ($user_location, $car_price, $car_count, $ids) {
            $total_price = 0;

            $total_price = ((float)$user_location->distance * $car_price->price_per_km);
            if ($total_price < $car_price->base_price) {
                $total_price = $car_price->base_price;
            }
            $latitute = $user_location->pickup_latitude;
            $longitute = $user_location->pickup_longitude;
            $car_drivers = Car::whereIn('user_id', $ids)->where('car_model_id', $model->id)->pluck('user_id')->toArray();
            $last_location = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $car_drivers)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->first();

            $total_time = 0;
            $avg_review = 0;
            if ($last_location) {

                $from_address = $user_location->pickup_latitude . ", " . $user_location->pickup_longitude;
                $to_address = $last_location->latitude . ", " . $last_location->longitude;
                $get_distance_data = $this->getDistance($from_address, $to_address);
                if (isset($get_distance_data['distance'])) {

                    $total_distance = $get_distance_data['distance'];
                    $total_time = $get_distance_data['duration'];
                }
                $avg_review = BookingReview::where('driver_id', $last_location->driver_id)->avg('rating');
            }

            return [
                'id' => $model->id,
                'car_category_id' => $model->car_category_id,
                'model_name' => $model->model_name,
                'image_path' => $model->image_path,
                'time_taken' => $total_time . " away",
                'total_price' => round($total_price),
                'avg_review' => round($avg_review, 1),
            ];
        });
        return response()->json([
            "status" => true,
            "message" => "Car Model List",
            "data" => $data
        ]);
    }

    public function getDistance($origins, $destinations)
    {

        $setting = Setting::first();
        $url = "https://maps.googleapis.com/maps/api/distancematrix/json?destinations=" . urlencode($destinations) . "&origins=" . urlencode($origins) . "&key=" . $setting->google_api_key;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                "accept: application/json; charset=utf-8",
                "cache-control: no-cache",
                "content-type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $result = json_decode($response, true);

        //dd($result);
        if (isset($result['rows'])) {
            $data['distance'] = $result['rows'][0]['elements'][0]['distance']['text'];
            $data['distance_in_meter'] = $result['rows'][0]['elements'][0]['distance']['value'];
            $data['duration'] = $result['rows'][0]['elements'][0]['duration']['text'];
            $data['duration_in_meter'] = $result['rows'][0]['elements'][0]['duration']['value'];
            return $data;
        } else {
            return false;
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  car_model_id string required  Example: 
     * @response  {
        "status": true,
        "message": "Trip request send successfully",
        "data": {
            "user_id": 2,
            "trip_type": 1,
            "driver_id": 3,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "date": "2025-01-13",
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": 1,
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "distance": 3000,
            "total_distance": null,
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "created_at": "2025-01-13T06:35:36.000000Z",
            "id": 1,
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function rideStart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_model_id" =>  "required|exists:car_models,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $setting = Setting::first();
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        $current_time = date('H:i:s');
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $model_ids = Car::where('car_model_id', $request->car_model_id)->where('active', 1)->pluck('user_id')->toArray();
        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();

        $driver_location = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $model_ids)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->first();

        /* For distance
        ->having('distance','<', env('SET_DISTANCE',0.300))->where('date', date('Y-m-d')) */
        if (is_null($driver_location)) {
            return response()->json([
                "status" => false,
                "message" => "No driver found in this area",
            ]);
        }

        $user = Auth::user();
        $driver = User::find($driver_location->driver_id);
        $car = Car::with('car_model', 'user')->where('user_id', $driver->id)->where('active', 1)->first();
        $time = '2025-01-01 ' . date('H:i:s');
        $search_date_time = date('Y-m-d H:i:s', strtotime($time));
        $car_price = CarCategoryPrice::where('car_category_id', $car->car_category_id)->WhereRaw(
            'TIMESTAMP(`start_date`,`start_time`) <= ?',
            $search_date_time
        )->WhereRaw(
            'TIMESTAMP(`end_date`,`end_time`) >= ?',
            $search_date_time
        )->first();
        if (is_null($car_price)) {
            return response()->json([
                "status" => false,
                "message" => "No driver found in this area",
            ]);
        }
        $total_price = 0;
        $total_price = ((float)$user_location->distance * $car_price->price_per_km);
        if ($total_price < $car_price->base_price) {
            $total_price = $car_price->base_price;
        }
        $is_first_ride = Booking::where('user_id', $user->id)->where('status', 4)->count();
        $discount_amount = 0;
        $discount = 0;
        //Check First Ride//
        /*  if ($is_first_ride == 0 && $setting->first_trip_discount > 0) {
            $discount = $setting->first_trip_discount;
            $discount_amount = (((float)$total_price * $setting->first_trip_discount) / 100);
            $total_price = ((float)$total_price - (float)$discount_amount);
        } */
        $round_trip_pickup_location = null;
        $round_trip_pickup_latitude = null;
        $round_trip_pickup_longitude = null;
        $round_trip_drop_location = null;
        $round_trip_drop_latitude = null;
        $round_trip_drop_longitude = null;
        if ($user_location->trip_type == "2") {
            $round_trip_pickup_location = $user_location->drop_location;
            $round_trip_pickup_latitude = $user_location->drop_latitude;
            $round_trip_pickup_longitude = $user_location->drop_longitude;
            $round_trip_drop_location = $user_location->pickup_location;
            $round_trip_drop_latitude = $user_location->pickup_latitude;
            $round_trip_drop_longitude = $user_location->pickup_longitude;
        }
        $ride_id = null;
        while (true) {
            $numSeed = "0123456789";
            $shuffled = str_shuffle($numSeed);
            $temp_ride_id  =  substr($shuffled, 1, 12);
            $ride_id = $temp_ride_id;
            $oldData = Booking::where('ride_id', $ride_id)->count();
            if ($oldData == 0) {
                break;
            }
        }
        $booking = Booking::create([
            'ride_id' => $ride_id,
            'user_id' => $user->id,
            'trip_type' => $user_location->trip_type,
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_phone' => $driver->phone,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'date' => date('Y-m-d'),
            'pickup_location' => $user_location->pickup_location,
            'pickup_latitude' => $user_location->pickup_latitude,
            'pickup_longitude' => $user_location->pickup_longitude,
            'drop_location' => $user_location->drop_location,
            'drop_latitude' => $user_location->drop_latitude,
            'drop_longitude' => $user_location->drop_longitude,
            'round_trip_pickup_location' => $round_trip_pickup_location,
            'round_trip_pickup_latitude' => $round_trip_pickup_latitude,
            'round_trip_pickup_longitude' => $round_trip_pickup_longitude,
            'round_trip_drop_location' => $round_trip_drop_location,
            'round_trip_drop_latitude' => $round_trip_drop_latitude,
            'round_trip_drop_longitude' => $round_trip_drop_longitude,
            'car_type' => $car->fuel_type,
            'car_model_id' => $car->car_model_id,
            'car_model' => $car->car_model->model_name,
            'car_image' => $car->car_model->image,
            'base_price' => $car_price->base_price,
            'rate_per_km' => $car_price->price_per_km,
            'round_trip_base_price' => $user_location->trip_type == 2 ? $car_price->base_price : 0,
            'round_trip_rate_per_km' => $user_location->trip_type == 2 ? $car_price->price_per_km : 0,
            'total_amount' => round($total_price),
            'total' => round($total_price),
            'distance' => $user_location->distance,
            'total_distance' => $user_location->distance_in_text,
            'trip_time' => $user_location->trip_time,
            'discount' => $discount,
            'discount_amount' => $discount_amount,
        ]);
        if ($booking) {
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'driver_id' => $driver->id,
                'status' => 1,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $title =  "New Booking Request";
            $msg = "You have a New Booking Request. Please Accept.";

            $notification_data['id'] =  (string)$booking->id;
            $notification_data['status'] =  (string)$booking->status;
            $this->sendDriverNotification($booking->driver_id, $title, $msg, $notification_data);

            $user_location->delete();
            return response()->json([
                "status" => true,
                "message" => "Trip request send successfully",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Something went wrong",
            ]);
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  car_model_id string required  Example: 
     * @response  {
        "status": true,
        "message": "Trip request send successfully",
        "data": {
            "user_id": 2,
            "trip_type": 1,
            "driver_id": 3,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "date": "2025-01-13",
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": 1,
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "distance": 3000,
            "total_distance": null,
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "created_at": "2025-01-13T06:35:36.000000Z",
            "id": 1,
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function rideRetry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $setting = Setting::first();
        $booking = Booking::where('id', $request->booking_id)->where('user_id', $user->id)->where('status', 0)->first();
        if (is_null($booking)) {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
        $current_time = date('H:i:s');
        $latitute = $booking->pickup_latitude;
        $longitute = $booking->pickup_longitude;
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('active', 1)->pluck('id')->toArray();
        $rejected_driver_ids = BookingCarAsign::where('booking_id', $booking->id)->where('status', 6)->wheredate('date_time', date('Y-m-d'))->pluck('driver_id')->toArray();
        $model_ids = Car::where('car_model_id', $booking->car_model_id)->where('active', 1)->pluck('user_id')->toArray();
        $driver_location = DriverLocationTrack::select('id', 'driver_id', 'latitude', 'longitude', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
            * cos(radians(latitude)) 
            * cos(radians(longitude) - radians(" . $longitute . ")) 
            + sin(radians(" . $latitute . ")) 
            * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $model_ids)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->whereNotIn('driver_id', $rejected_driver_ids)->where('date_time', '>', $current_date_time)->orderBy('distance', 'asc')->first();

        if (is_null($driver_location)) {
            $booking->update(['status' => 0]);

            return response()->json([
                "status" => false,
                "message" => "No driver found in this area",
            ]);
        }

        $driver = User::find($booking->driver_id);
        $car = Car::with('car_model', 'user')->where('user_id', $driver->id)->where('active', 1)->first();
        $car_price = CarCategoryPrice::where('car_category_id', $car->car_category_id)->Where('start_time', '<=', $current_time)->Where('end_time', '>=', $current_time)->first();

        if (is_null($car_price)) {
            $booking->update(['status' => 0]);
            return response()->json([
                "status" => false,
                "message" => "Not driver found in this area",
            ]);
        }
        $total_price = 0;
        $total_price = round($booking->distance * $car_price->price_per_km);
        if ($total_price < $car_price->base_price) {
            $total_price = $car_price->base_price;
        }
        $is_first_ride = Booking::where('user_id', $user->id)->count();
        $discount_amount = 0;
        $discount = 0;
        //Check First Ride//
        if ($is_first_ride == 0 && $setting->first_trip_discount > 0) {
            $discount = $setting->first_trip_discount;
            $discount_amount = (((float)$total_price * $setting->first_trip_discount) / 100);
            $total_price = ((float)$total_price - (float)$discount_amount);
        }

        $booking->update([
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_phone' => $driver->phone,
            'date' => date('Y-m-d'),
            'car_type' => $car->fuel_type,
            'car_model' => $car->model_name,
            'car_image' => $car->car_model->image_path,
            'base_price' => $car_price->base_price,
            'rate_per_km' => $car_price->price_per_km,
            'total_amount' => round($total_price),
            'discount' => $discount,
            'discount_amount' => $discount_amount,
            'status' => 1,
        ]);
        if ($booking) {
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'driver_id' => $driver->id,
                'status' => 1,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $title =  "New Booking Request";
            $msg = "You have a New Booking Request. Please Accept.";

            $notification_data['id'] =  (string)$booking->id;
            $notification_data['status'] =  (string)$booking->status;
            $this->sendUserNotification($booking->driver_id, $title, $msg, $notification_data);

            return response()->json([
                "status" => true,
                "message" => "Trip request send successfully",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Something went wrong",
            ]);
        }
    }

    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function bookingDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $booking = Booking::with("user:id,image", "driver:id,image")->where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
        $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
        $booking['driver_rating'] = round($driver_rating, 1);
        $isAccepted = false;
        if ($booking->status == "2" || $booking->status == "3") {
            $isAccepted = true;
        }
        return response()->json([
            "status" => true,
            "message" => "Booking Details",
            "data" => $booking,
            "isAccepted" => $isAccepted,
            "booking_id" => $booking->id,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function rideDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $booking = Booking::with("user:id,image", "driver:id,image")->where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
        $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
        $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
        $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->where('status', 1)->latest()->first();
        $booking['driver_rating'] = round($driver_rating, 1);
        $isAccepted = false;
        if ($booking->status == "2" || $booking->status == "3") {
            $isAccepted = true;
        }

        $booking['isAccepted'] = $isAccepted;
        $booking['driver_latitude'] =  (string)$driver_location->latitude;
        $booking['driver_longitude'] =  (string)$driver_location->longitude;
        $booking['car_type_image_path'] =  $booking->car_model_name->car_type->image_path;
        $notification_data['isAccepted'] = "true";
        $notification_data['id'] =  $booking->id;
        $notification_data['trip_type'] =  $booking->trip_type;
        $notification_data['pickup_location'] =  $booking->pickup_location;
        $notification_data['pickup_latitude'] =  $booking->pickup_latitude;
        $notification_data['pickup_longitude'] =  $booking->pickup_longitude;
        $notification_data['drop_location'] =  $booking->drop_location;
        $notification_data['drop_latitude'] =  $booking->drop_latitude;
        $notification_data['drop_longitude'] =  $booking->drop_longitude;
        $notification_data['car_type_image_path'] =  $booking->car_model_name->car_type->image_path;
        $notification_data['car_image'] =  $booking->image_path;
        $notification_data['car_model'] =  $booking->car_model;
        $notification_data['driver_name'] =  $booking->driver_name;
        $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
        $notification_data['driver_phone'] =  $booking->driver_phone;
        $notification_data['total_amount'] =  $booking->total_amount;
        $notification_data['total'] =  $booking->total;
        $notification_data['driver_rating'] =  round($driver_rating, 1);
        $notification_data['rating_count'] =  $rating_count;

        return response()->json([
            "status" => true,
            "message" => "Booking Details",
            "data" => $booking,
            "isAccepted" => $isAccepted,
            "booking_id" => $booking->id,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Summary",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function bookingSummary(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $booking = Booking::with("user:id,image")->where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
        $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
        $booking['driver_rating'] = round($driver_rating, 1);

        return response()->json([
            "status" => true,
            "message" => "Booking Summary",
            "data" => $booking,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function completeTripDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $booking = Booking::with('review', 'driver:id,name,image')->where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
        $total_rating = BookingReview::where('driver_id', $booking->driver_id)->count();
        $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
        $booking['driver_rating'] = round($driver_rating, 1);
        $booking['total_rating'] = $total_rating;

        return response()->json([
            "status" => true,
            "message" => "Complete Trip Details",
            "data" => $booking,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function getDriverCurrentLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
        if ($booking) {
            $isAccepted = false;
            if ($booking->status == "3") {
                $isAccepted = true;
            }
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            return response()->json([
                "status" => true,
                "message" => "Get Driver Current Location",
                "data" => $booking,
                "driver_location" => $driver_location,
                "isAccepted" => $isAccepted,
            ]);
        }
        return response()->json([
            "status" => false,
            "message" => "Booking not found",
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function bookingCancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        //$user = User::find(11);

        $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id])->whereIn('status', [1, 2])->first();
        if ($booking) {
            //dd($booking);
            $booking->update(['status' => 5]);
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'driver_id' => $booking->driver_id,
                'status' => 5,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $title =  "Booking Cancelled";
            $msg = "Sorry! Your Trip has been Cancelled by the Customer";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['status'] =  (string)$booking->status;
            $this->sendUserNotification($booking->driver_id, $title, $msg, $notification_data);
            //$this->sendNotification($booking->driver_id, $title, $msg);
            return response()->json([
                "status" => true,
                "message" => "Booking Details",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 
     *   @bodyParam  distance_in_text string required  Example: 
     *   @bodyParam  distance string required  Example: 
     *   @bodyParam  drop_location string required  Example: 
     *   @bodyParam  drop_latitude string required  Example: 
     *   @bodyParam  drop_longitude string required  Example: 
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */


    public function changeDropLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "drop_location" =>  "required",
            "drop_longitude" =>  "required",
            "drop_latitude" =>  "required",
            "distance" =>  "required|numeric|gt:0",
            "distance_in_text" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        //$user = User::find(11);

        $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id])->whereIn('status', [1, 2, 3])->first();
        if ($booking) {
            //dd($booking);
            $total_price = 0;
            if ((float)$request->distance > 0) {

                $total_price = ((float)$request->distance * $booking->rate_per_km);
            }
            if ($total_price < $booking->base_price) {
                $total_price = $booking->base_price;
            }
            $booking->update([
                'drop_location' => $request->drop_location,
                'drop_latitude' => $request->drop_latitude,
                'drop_longitude' => $request->drop_longitude,
                'distance' => $request->distance,
                'total_distance' => $request->distance_in_text,
                'total_amount' => round($total_price),
                'total' => round($total_price),
            ]);
            $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id])->first();
            $title =  "Drop Location Updated";
            $msg = "Drop off location updated";
            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['pickup_location'] =  (string)$booking->pickup_location;
            $notification_data['drop_location'] =  (string)$booking->drop_location;
            $notification_data['drop_latitude'] =  (string)$booking->drop_latitude;
            $notification_data['drop_longitude'] =  (string)$booking->drop_longitude;
            $notification_data['image_path'] =  (string)$booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  (string)$booking->car_model;
            $notification_data['driver_name'] =  (string)$booking->driver_name;
            $notification_data['registration_no'] =  (string)$booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)"7";
            $notification_data['driver_rating'] =  (string)round($driver_rating, 2);
            $notification_data['rating_count'] =  (string)$rating_count;
            $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
            $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
            $this->sendUserNotification($booking->driver_id, $title, $msg, $notification_data);
            $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
            return response()->json([
                "status" => true,
                "message" => "Booking Details",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 
     *   @bodyParam  distance_in_text string required  Example: 
     *   @bodyParam  distance string required  Example: 
     *   @bodyParam  drop_location string required  Example: 
     *   @bodyParam  drop_latitude string required  Example: 
     *   @bodyParam  drop_longitude string required  Example: 
     * @response  {
        "status": true,
        "message": "Booking Details",
        "data": {
            "id": 1,
            "user_id": 2,
            "driver_id": 3,
            "trip_type": 1,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "start_date": null,
            "end_date": null,
            "date": "2025-01-13",
            "start_time": null,
            "end_time": null,
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": "1",
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "waiting_time": null,
            "waiting_time_charge": null,
            "travel_time": null,
            "discount": null,
            "discount_amount": null,
            "commission_percentage": null,
            "commission_amount": null,
            "distance": 3000,
            "total_distance": null,
            "trip_time": null,
            "otp": null,
            "payment_status": 0,
            "payment_mode": null,
            "status": 1,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */


    public function changeRoundTripDropLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "drop_location" =>  "required",
            "drop_longitude" =>  "required",
            "drop_latitude" =>  "required",
            "distance" =>  "required|numeric|gt:0",
            "distance_in_text" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        //$user = User::find(11);

        $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id, 'trip_type' => 2])->whereIn('status', [1, 2, 3])->first();
        if ($booking) {
            //dd($booking);
            $total_price = 0;
            if ((float)$request->distance > 0) {

                $total_price = ((float)$request->distance * $booking->round_trip_rate_per_km);
            }
            if ($total_price < $booking->round_trip_rate_per_km) {
                $total_price = $booking->round_trip_base_price;
            }
            $total =  (float)$total_price + (float)$booking->total_amount + (float)$booking->waiting_time_charge;
            $booking->update([
                'round_trip_drop_location' => $request->drop_location,
                'round_trip_drop_latitude' => $request->drop_latitude,
                'round_trip_drop_longitude' => $request->drop_longitude,
                'round_trip_distance' => $request->distance,
                'round_trip_total_distance' => $request->distance_in_text,
                'round_trip_total_amount' => round($total_price),
                'total' => round($total),
            ]);
            $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id, 'trip_type' => 2])->first();
            $title =  "Drop Location Updated";
            $msg = "Drop off location updated by the Customer";
            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['pickup_location'] =  $booking->round_trip_pickup_location;
            $notification_data['drop_location'] =  $booking->round_trip_drop_location;
            $notification_data['car_image'] =  $booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  $booking->car_model;
            $notification_data['driver_name'] =  $booking->driver_name;
            $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
            return response()->json([
                "status" => true,
                "message" => "Booking Details",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 1
     *   @bodyParam  rating string required  Example: 5
     *   @bodyParam  comment string required  Example: good job
     * @response  {
        "status": true,
        "message": "Rating submit successfully",
        "data": {
            "user_id": 2,
            "driver_id": 3,
            "rating": "5",
            "comment": "good job",
            "date": "2025-01-14",
            "updated_at": "2025-01-14T12:01:47.000000Z",
            "created_at": "2025-01-14T12:01:47.000000Z",
            "id": 1
        }
    }
     */

    public function tripReviewSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "rating" =>  "required|digits_between:1,5",
            "comment" =>  "nullable",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();

        $booking = Booking::where(['id' => $request->booking_id, 'user_id' => $user->id])->where('status', 4)->first();
        if ($booking) {

            $checkReview = BookingReview::where([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
            ])->first();
            if ($checkReview) {
                return response()->json([
                    "status" => false,
                    "message" => "Review already submitted",
                ]);
            }
            $rating = BookingReview::create([
                'user_id' => $user->id,
                'driver_id' => $booking->driver_id,
                'booking_id' => $booking->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'date' => date('Y-m-d'),
            ]);
            return response()->json([
                "status" => true,
                "message" => "Rating submit successfully",
                "data" => $rating
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }
    /** 
     * @authenticated
     *   @bodyParam  search_name string required  Example: 
     *   @bodyParam  from_date string required  Example: 2025--01-10
     *   @bodyParam  to_date string required  Example: 2025--01-12
     *   @bodyParam  search_status string required  Example: 
     * @response  {
        "status": true,
        "message": "Trip History",
        "data": [
            {
                "id": 1,
                "user_id": 2,
                "driver_id": 3,
                "trip_type": 1,
                "driver_name": "John User",
                "driver_phone": "9876545400",
                "customer_name": "Test User",
                "customer_email": "animeshmondal832@gmail.com",
                "customer_phone": "9876545434",
                "pickup_location": "Bidhannagar station",
                "drop_location": "sector 5",
                "date": "2025-01-13",
                "status": 4,
                "review_count": 1,
                "image_path": null,
                "current_status": "Completed Trip"
            }
        ]
    }
     */

    public function tripHistory(Request $request)
    {

        $offset = 0;
        $limit = 10;

        if ($request->offset)
            $offset = $request->offset;

        if ($request->limit)
            $limit = $request->limit;

        $user = Auth::user();

        $query = Booking::withCount('review')->where('user_id',  $user->id)->where('status', 4)->latest();
        if ($request->search_name) {
            $name = $request->search_name;
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }

        if ($request->from_date) {
            $date['form_date'] = $request->from_date;
            $query->where(DB::raw("DATE(date)"), '>=', date('Y-m-d', strtotime($date['form_date'])));
        }
        if ($request->to_date) {
            $date['to_date'] = $request->to_date;
            $query->where(DB::raw("DATE(date)"), '<=', date('Y-m-d', strtotime($date['to_date'])));
        }



        $completed_bookings = $query->offset($offset)->limit($limit)->get();

        $cancelled_query = Booking::withCount('review')->where('user_id',  $user->id)->where('status', 5)->latest();
        if ($request->search_name) {
            $name = $request->search_name;
            $cancelled_query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }

        if ($request->from_date) {
            $date['form_date'] = $request->from_date;
            $cancelled_query->where(DB::raw("DATE(date)"), '>=', date('Y-m-d', strtotime($date['form_date'])));
        }
        if ($request->to_date) {
            $date['to_date'] = $request->to_date;
            $cancelled_query->where(DB::raw("DATE(date)"), '<=', date('Y-m-d', strtotime($date['to_date'])));
        }



        $cancelled_bookings = $cancelled_query->offset($offset)->limit($limit)->get();

        $ongoing_bookings = Booking::withCount('review')->where('user_id',  $user->id)->whereIn('status', [2, 3])->first();
        $data['cancelled_bookings'] = $cancelled_bookings;
        $data['completed_bookings'] = $completed_bookings;
        $data['ongoing_bookings'] = $ongoing_bookings;

        return response()->json([
            "status" => true,
            "message" => "Trip History",
            "data" => $data
        ]);
    }

    /** 
     * @authenticated
     * @response  {
        "status": true,
        "message": "Location update successfully",
        "data": [
            {
                "id": 1,
                "pickup_location": "Bidhannagar station",
                "pickup_latitude": "23.5178",
                "pickup_longitude": "87.3460",
                "distance": 9.493529796600342e-5
            }
        ]
            "driver_location":[
            ]
    }
     */

    public function getOngoingTrip(Request $request)
    {

        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $user = Auth::user();
        $radius = 20; //KM
        $trips = Booking::with('driver:id,name,image')->where('user_id', $user->id)->where('status', 3)->latest()->first();
        return response()->json([
            "status" => true,
            "message" => "Ongoing Tripe",
            "data" => $trips,
        ]);
    }
    /** 
     * @authenticated
     * @response  {
        "status": true,
        "message": "Location update successfully",
        "data": [
            {
                "id": 1,
                "pickup_location": "Bidhannagar station",
                "pickup_latitude": "23.5178",
                "pickup_longitude": "87.3460",
                "distance": 9.493529796600342e-5
            }
        ]
            "driver_location":[
            ]
    }
     */

    public function changeOngoingTripStatus(Request $request)
    {

        $user = Auth::user();
        $user->update(['is_ongoing_trip' => 0]);
        return response()->json([
            "status" => true,
            "message" => "Status Change successfully",
        ]);
    }

    public function testNotifications(Request $request)
    {
        $title = "Test Notification";
        $msg = "Test Notification";
        $notification_data = [
            "id" => '1',
            "subject" => 'Test Mode',
        ];
        $this->sendUserNotification($request->user_id, $title, $msg, $notification_data);
        return response()->json([
            "status" => true,
            "message" => "Send",
        ]);
    }

    /** 
     * @authenticated
     *   @bodyParam  latitude string required  Example: 
     *   @bodyParam  longitude string required  Example:  
     * @response  {
        "status": true,
        "message": "Get Active Drivers Location",
        "data" : []
    }
     */

    public function getActiveDrivers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "latitude" =>  "required|numeric",
            "longitude" =>  "required|numeric",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }
        $user = Auth::user();
        $radius = 7;
        $current_time = date('H:i:s');
        $latitute = $request->latitude;
        $longitute = $request->longitude;
        $current_date_time = date('Y-m-d H:i:s', strtotime('-2 minutes'));
        $current_time = date('H:i:s');
        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();
        /*  dump($on_trip_driver_ids);
 dd($active_driver_ids); */
        /*  $driver_locations = DriverLocationTrack::with('driver.car.car_model')->select('id', 'driver_id', 'latitude', 'longitude', 'date_time', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
         * cos(radians(latitude)) 
         * cos(radians(longitude) - radians(" . $longitute . ")) 
         + sin(radians(" . $latitute . ")) 
         * sin(radians(latitude))) AS distance"))->having('distance','<=', $radius)->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->where('date_time', '>', $current_date_time)->orderBy('date_time','desc')->groupBy('driver_id')->get(); */
        $driver_locations = DriverLastLocation::with('driver.car.car_model', 'driver.car.car_type')->select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('date',  date('Y-m-d'))->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->get();

        if (count($driver_locations) == 0) {
            return response()->json([
                "status" => false,
                "message" => "No driver found in this area",
            ]);
        }
        //env('SET_DISTANCE',8)
        $data = $driver_locations->map(function ($driver_location) {

            return [
                'id' => $driver_location->id,
                'driver_id' => $driver_location->driver_id,
                'latitude' => $driver_location->latitude,
                'longitude' => $driver_location->longitude,
                'distance' => $driver_location->distance,
                'date_time' => $driver_location->date_time,
                //'image_path' => $driver_location->driver->car->car_model->image_path,
                'image_path' => $driver_location->driver->car->car_type->image_path,
            ];
        });

        return response()->json([
            "status" => true,
            "message" => "Get Active Drivers Location",
            "data" => $data,
        ]);
    }

    /** 
     * @authenticated
     * @response  {
    "status": true,
    "message": "Car Model List",
    "data": [
        {
            "id": 1,
            "description": "Auto",
            "image_path": "http://localhost/quickcab/storage/app/public/car_category_images/1736252900-7821.png",
            "slider_image_path": "http://localhost/quickcab/storage/app/public/car_category_images/1736252900-2082.png",
            "models": [
                {
                    "id": 2,
                    "car_category_id": 1,
                    "model_name": "model 2",
                    "description": "test2",
                    "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-7558.webp",
                    "time_taken": "3 hours 10 mins away",
                    "arrival_time": "2026-02-13 18:08:29",
                    "total_price": 20,
                    "avg_review": 0
                }
            ]
        },
        {
            "id": 2,
            "description": "Taxi",
            "image_path": "http://localhost/quickcab/storage/app/public/car_category_images/1741162159-4436.jpg",
            "slider_image_path": "http://localhost/quickcab/storage/app/public/car_category_images/1741162159-6386.webp",
            "models": []
        }
    ]
}
     */

    public function getModels(Request $request)
    {

        $user = Auth::user();
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $time = '2025-01-01 ' . date('H:i:s');
        $search_date_time = date('Y-m-d H:i:s', strtotime($time));
        $car_price = CarCategoryPrice::WhereRaw(
            'TIMESTAMP(`start_date`,`start_time`) <= ?',
            $search_date_time
        )->WhereRaw(
            'TIMESTAMP(`end_date`,`end_time`) >= ?',
            $search_date_time
        )->first();
        if (is_null($car_price)) {
            return response()->json([
                "status" => true,
                "message" => "Car Model List",
                "data" => []
            ]);
        }
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        //$current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;
        $radius = 20; //KM
        $today = date('Y-m-d');
        $current_time = date('Y-m-d 01:00:00');

        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();



        $driver_ids = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->get();


        //->where('date',  $today)


        $last_location = null;
        $car_count = count($driver_ids);
        $ids = [];
        if (count($driver_ids)) {
            foreach ($driver_ids as $key => $id) {
                if ($key == 0) {
                    $last_location = DriverLastLocation::where('driver_id', $id->driver_id)->first();
                }
                $ids[$key] = $id->driver_id;
            }
        }

        $model_ids = Car::whereIn('user_id', $ids)->where('active', 1)->pluck('car_model_id')->toArray();
        $cate_ids = Car::whereIn('user_id', $ids)->where('active', 1)->pluck('car_category_id')->toArray();
        $categories = CarCategory::where('active', 1)->whereIn('id',  $cate_ids)->oldest()->get();
        $car_categories = [];
        if (count($categories) > 0) {
            foreach ($categories as $key => $category) {
                $car_categories[$key]['id'] = $category->id;
                $car_categories[$key]['name'] = $category->name;
                $car_categories[$key]['description'] = $category->description;
                $car_categories[$key]['image_path'] = $category->image_path;
                $car_categories[$key]['slider_image_path'] = $category->slider_image_path;
                $sub_categories = SubCategory::where('car_category_id', $category->id)->where('active', 1)->get();
                if (count($sub_categories)) {
                    $count = 0;
                    foreach ($sub_categories as $key2=>$sub_category) {
                        $modelIds = CarModel::where('sub_category_id', $sub_category->id)->where('active', 1)->whereIn('id', $model_ids)->pluck('id')->toArray();
                       
                        if(count($modelIds)){

                        

                            $total_price = 0;
    
                            $total_price = ((float)$user_location->distance * $car_price->price_per_km);
                            if ($total_price < $car_price->base_price) {
                                $total_price = $car_price->base_price;
                            }
                            $latitute = $user_location->pickup_latitude;
                            $longitute = $user_location->pickup_longitude;
                            $car_drivers = Car::whereIn('user_id', $ids)->where('active', 1)->whereIn('car_model_id', $modelIds)->pluck('user_id')->toArray();
                            $last_location = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
                            * cos(radians(latitude)) 
                            * cos(radians(longitude) - radians(" . $longitute . ")) 
                            + sin(radians(" . $latitute . ")) 
                            * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $car_drivers)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->first();
    
                            $total_time = 0;
                            $duration_in_minutes = 0;
                            $avg_review = 0;
                            if ($last_location) {
    
                                $from_address = $user_location->pickup_latitude . ", " . $user_location->pickup_longitude;
                                $to_address = $last_location->latitude . ", " . $last_location->longitude;
                                $get_distance_data = $this->getDistance($from_address, $to_address);
                                if (isset($get_distance_data['distance'])) {
    
                                    $total_distance = $get_distance_data['distance'];
                                    $total_time = $get_distance_data['duration'];
                                    $duration_in_minutes = $get_distance_data['duration_in_meter'];
                                }
                                $avg_review = BookingReview::where('driver_id', $last_location->driver_id)->avg('rating');
                            }
                            $arrival_time = "";
                            $time = 0;
                            if ($duration_in_minutes > 0) {
                                $time = round(($duration_in_minutes / 60));
                                $arrival_time = date('Y-m-d H:i:s', strtotime('+' . $time . ' minutes'));
                            } else {
                                $arrival_time = date('Y-m-d H:i:s', strtotime('+1 minutes'));
                            }
    
                            $car_categories[$key]['sub_categories'][$count] = [
                                'id' => $sub_category->id,
                                'car_category_id' => $sub_category->car_category_id,
                                'sub_category_id' => $sub_category->id,
                                'model_name' => $sub_category->name,
                                'description' => $sub_category->description,
                                'image_path' => $sub_category->image_path,
                                'time_taken' => $total_time,
                                'arrival_time' => $arrival_time,
                                'car_count' => count($car_drivers),
                                'total_price' => round($total_price),
                                'avg_review' => round($avg_review, 1),
                            ];
                            $count+=1;
                        }
                          
                    }
                } else {
                    $total_price = 0;

                        $total_price = ((float)$user_location->distance * $car_price->price_per_km);
                        if ($total_price < $car_price->base_price) {
                            $total_price = $car_price->base_price;
                        }
                        $latitute = $user_location->pickup_latitude;
                        $longitute = $user_location->pickup_longitude;
                        $car_drivers = Car::whereIn('user_id', $ids)->where('active', 1)->where('car_category_id', $category->id)->pluck('user_id')->toArray();
                        $last_location = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
                    * cos(radians(latitude)) 
                    * cos(radians(longitude) - radians(" . $longitute . ")) 
                    + sin(radians(" . $latitute . ")) 
                    * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $car_drivers)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->first();

                        $total_time = 0;
                        $duration_in_minutes = 0;
                        $avg_review = 0;
                        if ($last_location) {

                            $from_address = $user_location->pickup_latitude . ", " . $user_location->pickup_longitude;
                            $to_address = $last_location->latitude . ", " . $last_location->longitude;
                            $get_distance_data = $this->getDistance($from_address, $to_address);
                            if (isset($get_distance_data['distance'])) {

                                $total_distance = $get_distance_data['distance'];
                                $total_time = $get_distance_data['duration'];
                                $duration_in_minutes = $get_distance_data['duration_in_meter'];
                                $avg_review = BookingReview::where('driver_id', $last_location->driver_id)->avg('rating');
                                $arrival_time = "";
                                $time = 0;
                                if ($duration_in_minutes > 0) {
                                    $time = round(($duration_in_minutes / 60));
                                    $arrival_time = date('Y-m-d H:i:s', strtotime('+' . $time . ' minutes'));
                                } else {
                                    $arrival_time = date('Y-m-d H:i:s', strtotime('+1 minutes'));
                                }
        
                                
                            }
                            if(count($car_drivers)){
                                $car_categories[$key]['car_category_id'] = $category->id;
                                $car_categories[$key]['model_name'] = $category->name;
                                $car_categories[$key]['image_path'] = $category->image_path;
                                $car_categories[$key]['time_taken'] = $total_time;
                                $car_categories[$key]['arrival_time'] = $arrival_time;
                                $car_categories[$key]['car_count'] =count($car_drivers);
                                $car_categories[$key]['total_price'] =round($total_price);
                                $car_categories[$key]['avg_review'] =round($avg_review,1);

                            }
                        }
                }
            }
        }


        return response()->json([
            "status" => true,
            "message" => "Car Model List",
            "data" => $car_categories
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  car_category_id string required  Example: 
     *   @bodyParam  sub_category_id string required  Example: 
     * @response  {
    "status": true,
    "message": "Car Driver List",
    "data": [
        {
            "id": 4,
            "car_id": 2,
            "driver_name": "Sumit Saha",
            "driver_phone": "9126101003",
            "car_category_id": 1,
            "model_name": "model 2",
            "description": "test2",
            "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-7558.webp",
            "time_taken": "3 hours 9 mins away",
            "arrival_time": "2026-02-13 19:58:30",
            "total_price": 20,
            "avg_review": 0
        }
    ]
}
     */

    public function getCarDriverList(Request $request)
    {

        $validator = Validator::make($request->all(), [
            "car_category_id" =>  "required|exists:car_categories,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $current_time = date('H:i:s');
        $time = '2025-01-01 ' . date('H:i:s');
        $search_date_time = date('Y-m-d H:i:s', strtotime($time));
        $car_price = CarCategoryPrice::where('car_category_id', $request->car_category_id)->WhereRaw(
            'TIMESTAMP(`start_date`,`start_time`) <= ?',
            $search_date_time
        )->WhereRaw(
            'TIMESTAMP(`end_date`,`end_time`) >= ?',
            $search_date_time
        )->first();
        if (is_null($car_price)) {
            return response()->json([
                "status" => true,
                "message" => "Car Model List",
                "data" => []
            ]);
        }
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        //$current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;
        $radius = 20; //KM


        if($request->sub_category_id){

            $modelsIds = CarModel::where('car_category_id', $request->car_category_id)->where('sub_category_id', $request->sub_category_id)->pluck('id')->toArray();
        }else{

            $modelsIds = CarModel::where('car_category_id', $request->car_category_id)->pluck('id')->toArray();
        }

        $car_model_driver_ids = Car::whereIn('car_model_id', $modelsIds)->where('active', 1)->pluck('user_id')->toArray();

        $on_trip_driver_ids = Booking::whereIn('status', [1, 2, 3])->pluck('driver_id')->toArray();
        $active_driver_ids = User::role('DRIVER')->whereIn('id', $car_model_driver_ids)->where('login_status', 1)->where('active', 1)->pluck('id')->toArray();



        $driver_ids = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(latitude)) 
        * cos(radians(longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(latitude))) AS distance"))->where('status', 1)->whereIn('driver_id', $active_driver_ids)->whereNotIn('driver_id', $on_trip_driver_ids)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->get();


        //->where('date',  $today)

        $last_location = null;
        $car_count = count($driver_ids);
        $ids = [];
        if (count($driver_ids)) {
            foreach ($driver_ids as $key => $id) {
                if ($key == 0) {
                    $last_location = DriverLastLocation::where('driver_id', $id->driver_id)->first();
                }
                $ids[$key] = $id->driver_id;
            }
        }

        $data = [];
        $drivers = User::role('DRIVER')->whereIn('id', $ids)->get();

        if (count($drivers) > 0) {
            foreach ($drivers as $key => $user) {
                $total_price = 0;

                $total_price = ((float)$user_location->distance * $car_price->price_per_km);
                if ($total_price < $car_price->base_price) {
                    $total_price = $car_price->base_price;
                }
                $latitute = $user_location->pickup_latitude;
                $longitute = $user_location->pickup_longitude;
                $last_location = DriverLastLocation::select('driver_id', 'latitude', 'longitude', 'date', 'status', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
                        * cos(radians(latitude)) 
                        * cos(radians(longitude) - radians(" . $longitute . ")) 
                        + sin(radians(" . $latitute . ")) 
                        * sin(radians(latitude))) AS distance"))->where('status', 1)->where('driver_id', $user->id)->having('distance', '<', env('SET_DISTANCE', 500))->orderBy('distance', 'asc')->first();

                $total_time = 0;
                $duration_in_minutes = 0;
                $avg_review = 0;
                if ($last_location) {

                    $from_address = $user_location->pickup_latitude . ", " . $user_location->pickup_longitude;
                    $to_address = $last_location->latitude . ", " . $last_location->longitude;
                    $get_distance_data = $this->getDistance($from_address, $to_address);
                    if (isset($get_distance_data['distance'])) {

                        $total_distance = $get_distance_data['distance'];
                        $total_time = $get_distance_data['duration'];
                        $duration_in_minutes = $get_distance_data['duration_in_meter'];
                    }
                    $avg_review = BookingReview::where('driver_id', $last_location->driver_id)->avg('rating');
                }
                $arrival_time = "";
                $time = 0;
                if ($duration_in_minutes > 0) {
                    $time = round(($duration_in_minutes / 60));
                    $arrival_time = date('Y-m-d H:i:s', strtotime('+' . $time . ' minutes'));
                } else {
                    $arrival_time = date('Y-m-d H:i:s', strtotime('+1 minutes'));
                }
                $car = Car::where('user_id', $user->id)->first();
                $car_model = CarModel::find($car->car_model_id);
                $data[$key] = [
                    'id' => $user->id,
                    'car_id' => $car->id,
                    'driver_name' => $user->name,
                    'driver_phone' => $user->phone,
                    'car_category_id' => $car_model->car_category_id,
                    'model_name' => $car_model->model_name,
                    'description' => $car_model->description,
                    'image_path' => $car_model->image_path,
                    'time_taken' => $total_time . " away",
                    'arrival_time' => $arrival_time,
                    'total_price' => round($total_price),
                    'avg_review' => round($avg_review, 1),
                ];
            }
        }



        return response()->json([
            "status" => true,
            "message" => "Car Driver List",
            "data" => $data
        ]);
    }

    /** 
     * @authenticated
     *   @bodyParam  car_model_id string required  Example: 
     * @response  {
        "status": true,
        "message": "Trip request send successfully",
        "data": {
            "user_id": 2,
            "trip_type": 1,
            "driver_id": 3,
            "driver_name": "John User",
            "driver_phone": "9876545400",
            "customer_name": "Test User",
            "customer_email": "animeshmondal832@gmail.com",
            "customer_phone": "9876545434",
            "date": "2025-01-13",
            "pickup_location": "Bidhannagar station",
            "pickup_latitude": "23.5178",
            "pickup_longitude": "87.3460",
            "drop_location": "sector 5",
            "drop_latitude": "22.5735",
            "drop_longitude": "88.4331",
            "car_type": 1,
            "car_model": null,
            "car_image": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png",
            "base_price": 20,
            "rate_per_km": 10,
            "round_trip_base_price": 0,
            "round_trip_rate_per_km": 0,
            "total_amount": 30,
            "distance": 3000,
            "total_distance": null,
            "updated_at": "2025-01-13T06:35:36.000000Z",
            "created_at": "2025-01-13T06:35:36.000000Z",
            "id": 1,
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function userTripStart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "car_id" =>  "required|exists:cars,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        $setting = Setting::first();
        $user_location = UserLocation::where('user_id', $user->id)->latest()->first();
        if (is_null($user_location)) {
            return response()->json([
                "status" => false,
                "message" => "Please add your pickup location",
            ]);
        }
        $current_time = date('H:i:s');
        $latitute = $user_location->pickup_latitude;
        $longitute = $user_location->pickup_longitude;

        $car = Car::with('car_model', 'user')->find($request->car_id);
        $user = Auth::user();
        $driver = User::find($car->user_id);
        $time = '2025-01-01 ' . date('H:i:s');
        $search_date_time = date('Y-m-d H:i:s', strtotime($time));
        $car_price = CarCategoryPrice::where('car_category_id', $car->car_category_id)->WhereRaw(
            'TIMESTAMP(`start_date`,`start_time`) <= ?',
            $search_date_time
        )->WhereRaw(
            'TIMESTAMP(`end_date`,`end_time`) >= ?',
            $search_date_time
        )->first();
        if (is_null($car_price)) {
            return response()->json([
                "status" => false,
                "message" => "No driver found in this area",
            ]);
        }
        $total_price = 0;
        $total_price = ((float)$user_location->distance * $car_price->price_per_km);
        if ($total_price < $car_price->base_price) {
            $total_price = $car_price->base_price;
        }
        $is_first_ride = Booking::where('user_id', $user->id)->where('status', 4)->count();
        $discount_amount = 0;
        $discount = 0;
        //Check First Ride//
        /*  if ($is_first_ride == 0 && $setting->first_trip_discount > 0) {
            $discount = $setting->first_trip_discount;
            $discount_amount = (((float)$total_price * $setting->first_trip_discount) / 100);
            $total_price = ((float)$total_price - (float)$discount_amount);
        } */
        $round_trip_pickup_location = null;
        $round_trip_pickup_latitude = null;
        $round_trip_pickup_longitude = null;
        $round_trip_drop_location = null;
        $round_trip_drop_latitude = null;
        $round_trip_drop_longitude = null;
        if ($user_location->trip_type == "2") {
            $round_trip_pickup_location = $user_location->drop_location;
            $round_trip_pickup_latitude = $user_location->drop_latitude;
            $round_trip_pickup_longitude = $user_location->drop_longitude;
            $round_trip_drop_location = $user_location->pickup_location;
            $round_trip_drop_latitude = $user_location->pickup_latitude;
            $round_trip_drop_longitude = $user_location->pickup_longitude;
        }
        $ride_id = null;
        while (true) {
            $numSeed = "0123456789";
            $shuffled = str_shuffle($numSeed);
            $temp_ride_id  =  substr($shuffled, 1, 12);
            $ride_id = $temp_ride_id;
            $oldData = Booking::where('ride_id', $ride_id)->count();
            if ($oldData == 0) {
                break;
            }
        }
        $booking = Booking::create([
            'ride_id' => $ride_id,
            'user_id' => $user->id,
            'trip_type' => $user_location->trip_type,
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_phone' => $driver->phone,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => $user->phone,
            'date' => date('Y-m-d'),
            'pickup_location' => $user_location->pickup_location,
            'pickup_latitude' => $user_location->pickup_latitude,
            'pickup_longitude' => $user_location->pickup_longitude,
            'drop_location' => $user_location->drop_location,
            'drop_latitude' => $user_location->drop_latitude,
            'drop_longitude' => $user_location->drop_longitude,
            'round_trip_pickup_location' => $round_trip_pickup_location,
            'round_trip_pickup_latitude' => $round_trip_pickup_latitude,
            'round_trip_pickup_longitude' => $round_trip_pickup_longitude,
            'round_trip_drop_location' => $round_trip_drop_location,
            'round_trip_drop_latitude' => $round_trip_drop_latitude,
            'round_trip_drop_longitude' => $round_trip_drop_longitude,
            'car_type' => $car->fuel_type,
            'car_model_id' => $car->car_model_id,
            'car_model' => $car->car_model->model_name,
            'car_image' => $car->car_model->image,
            'base_price' => $car_price->base_price,
            'rate_per_km' => $car_price->price_per_km,
            'round_trip_base_price' => $user_location->trip_type == 2 ? $car_price->base_price : 0,
            'round_trip_rate_per_km' => $user_location->trip_type == 2 ? $car_price->price_per_km : 0,
            'total_amount' => round($total_price),
            'total' => round($total_price),
            'distance' => $user_location->distance,
            'total_distance' => $user_location->distance_in_text,
            'trip_time' => $user_location->trip_time,
            'discount' => $discount,
            'discount_amount' => $discount_amount,
        ]);
        if ($booking) {
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'driver_id' => $driver->id,
                'status' => 1,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $title =  "New Booking Request";
            $msg = "You have a New Booking Request. Please Accept.";

            $notification_data['id'] =  (string)$booking->id;
            $notification_data['status'] =  (string)$booking->status;
            $this->sendDriverNotification($booking->driver_id, $title, $msg, $notification_data);

            $user_location->delete();
            return response()->json([
                "status" => true,
                "message" => "Trip request send successfully",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Something went wrong",
            ]);
        }
    }
}
