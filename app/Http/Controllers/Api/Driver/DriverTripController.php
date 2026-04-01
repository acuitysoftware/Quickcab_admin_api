<?php

namespace App\Http\Controllers\Api\Driver;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use App\Models\UserLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\DriverLocationTrack;
use App\Models\DriverLastLocation;
use Carbon\Carbon;
use DB;
use DateTime;
use Mail;
use App\Mail\TripRequestEmail;
use App\Mail\TripEndEmail;
use App\Models\Setting;
use App\Livewire\Traits\UserNotification;
use App\Livewire\Traits\UserNotificationWithData;
use App\Livewire\Traits\SendMessage;
use App\Models\BookingCarAsign;
use App\Models\BookingReview;
use App\Models\CarCategoryPrice;
use App\Models\DriverLoginTrack;

/**
 * @group  Driver Trip Management
 *
 * APIs for managing Service
 */
class DriverTripController extends Controller
{
    use UserNotification, SendMessage, UserNotificationWithData;
    /** 
     * @authenticated
     *   @bodyParam  latitude string required  Example: 
     *   @bodyParam  longitude string required  Example: 
     * @response  {
        "status": true,
        "message": "Location update successfully"
    }
     */

    public function updateLocation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "latitude" =>  "required|numeric",
            "longitude" =>  "required|numeric",
            "status" =>  "required|in:0,1",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }
        $driver = Auth::user();

        if ($driver->active == "0") {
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
        $data = DriverLocationTrack::create([
            'driver_id' => $driver->id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 1,
            'date_time' => date('Y-m-d H:i:s'),
        ]);

        $last_location = DriverLastLocation::where('driver_id', $driver->id)->first();
        if($last_location)
        {
            $last_location->update([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 1,
                'date' => date('Y-m-d'),
                'date_time' => date('Y-m-d H:i:s'),
            ]);
        }else{
            DriverLastLocation::create([
                'driver_id' => $driver->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'status' => 1,
                'date_time' => date('Y-m-d H:i:s'),
                'date' => date('Y-m-d'),
            ]);
        }


        return response()->json([
            "status" => true,
            "message" => "Location update successfully",
            "data" => $data
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  latitude string required  Example: 
     *   @bodyParam  longitude string required  Example: 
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
    }
     */

    public function getNewTrips(Request $request)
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
        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $latitute = $request->latitude;
        $longitute = $request->longitude;
        $radius = 20; //KM
        //dd($current_date_time);
        $trips = UserLocation::select('id', 'user_id', 'pickup_location', 'pickup_latitude', 'pickup_longitude', DB::raw("6371 * acos(cos(radians(" . $latitute . ")) 
        * cos(radians(pickup_latitude)) 
        * cos(radians(pickup_longitude) - radians(" . $longitute . ")) 
        + sin(radians(" . $latitute . ")) 
        * sin(radians(pickup_latitude))) AS distance"))->with('user:id,name')->where('created_at', '>', $current_date_time)->having('distance', '<', $radius)->get();




        return response()->json([
            "status" => true,
            "message" => "Location update successfully",
            "data" => $trips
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
    }
     */

    public function getRequestedTrip(Request $request)
    {

        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $user = Auth::user();
        $radius = 20; //KM

        $trips = Booking::with('driver:id,image', 'user:id,image')->where('driver_id', $user->id)->where('status', 1)->where('created_at', '>', $current_date_time)->latest()->first();
        return response()->json([
            "status" => true,
            "message" => "Request Tripe",
            "data" => $trips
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
    }
     */

    public function getAcceptedTrip(Request $request)
    {

        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $user = Auth::user();
        $radius = 20; //KM
        $location = DriverLocationTrack::where('driver_id', $user->id)->where('status', 1)->latest()->first();
        $trips = Booking::with('driver:id,name,image', 'user:id,image')->where('driver_id', $user->id)->whereIn('status', [2, 3])->latest()->first();
        if ($trips) {

            return response()->json([
                "status" => true,
                "message" => "Request Tripe",
                "data" => $trips,
                "driver_location" => $location,
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Request Tripe",
                "data" => [],
            ]);
        }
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
        $location = DriverLocationTrack::where('driver_id', $user->id)->where('status', 1)->latest()->first();
        $trips = Booking::with('driver:id,name,image')->where('driver_id', $user->id)->where('status', 3)->latest()->first();
        return response()->json([
            "status" => true,
            "message" => "Ongoing Tripe",
            "data" => $trips,
            "driver_location" => $location,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  latitude string required  Example: 
     *   @bodyParam  longitude string required  Example: 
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
    }
     */

    public function getonTrip(Request $request)
    {

        $current_date_time = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $user = Auth::user();
        $radius = 20; //KM
        $location = DriverLocationTrack::where('driver_id', $user->id)->where('status', 1)->latest()->first();
        $trips = Booking::with('driver:id,name,image')->where('driver_id', $user->id)->where('status', 3)->latest()->first();
        return response()->json([
            "status" => true,
            "message" => "Request Tripe",
            "data" => $trips,
            "driver_location" => $location,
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

        $booking = Booking::with('driver:id,name,image')->where(['id' => $request->booking_id, 'driver_id' => $user->id])->first();
        $location = DriverLocationTrack::where('driver_id', $user->id)->where('status', 1)->latest()->first();
        return response()->json([
            "status" => true,
            "message" => "Booking Details",
            "data" => $booking,
            "driver_location" => $location,
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 
     * @response {
        "status": true,
        "message": "Booking accepted successfully",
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
            "status": 2,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:39:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */


    public function bookingAccept(Request $request)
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
        //$booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id])->first();
        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 1])->first();
        if ($booking) {
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            $otp = rand(1000, 9999);
            $booking->update(['status' => 2]);
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'driver_id' => $booking->driver_id,
                'status' => 2,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $data['id'] = $booking->id;
            $data['otp'] = $otp;
            $booking->update(['otp' => $otp]);
            $phone_no = $booking->customer_phone;
            $template_id = "1707173875386140557";
            $message = "Dear user, your One Time Password for Quick Cab is " . $otp . ". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
            $response = $this->SendOtp($phone_no, $template_id, $message);
            // Mail::to($booking->customer_email)->send(new TripRequestEmail($data));
            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $title =  "Ride Request Accepted";
            $msg = "Driver Accepted your Ride Request and is on the way for pickup.";
            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['otp'] =  (string)$otp;
            $notification_data['pickup_location'] =  (string)$booking->pickup_location;
            $notification_data['drop_location'] =  (string)$booking->drop_location;
            $notification_data['image_path'] =  (string)$booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  (string)$booking->car_model;
            $notification_data['driver_name'] =  (string)$booking->driver_name;
            $notification_data['registration_no'] =  (string)$booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)$booking->status;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
            $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
            $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
            //$this->sendNotification($booking->user_id, $title, $msg);

            return response()->json([
                "status" => true,
                "message" => "Booking accepted successfully",
                // "data" => $booking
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
     * @response {
        "status": true,
        "message": "Booking accepted successfully",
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
            "status": 2,
            "created_at": "2025-01-13T06:35:36.000000Z",
            "updated_at": "2025-01-13T06:39:36.000000Z",
            "image_path": "http://localhost/quickcab/storage/app/public/http://localhost/quickcab/storage/app/public/car_model_images/1736319197-3468.png"
        }
    }
     */

    public function startTrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "otp" =>  "required|digits:4|exists:bookings,otp",
            "latitude" =>  "required",
            "longitude" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();

        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 2])->first();
        if ($booking) {
            $checkOtp = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 2, 'otp' => $request->otp])->first();
            if (is_null($checkOtp)) {
                return response()->json([
                    "status" => false,
                    "message" => "Invalid OTP",
                ]);
            }
            $booking->update([
                'start_date' => date('Y-m-d'),
                'start_time' => date('H:i:s'),
                'status' => 3,
                'otp' => null,
                'pickup_latitude' => $request->latitude,
                'pickup_longitude' => $request->longitude,
            ]);
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'driver_id' => $booking->driver_id,
                'status' => 3,
                'date_time' => date('Y-m-d H:i:s'),
            ]);

            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            $title =  "You Are On-Trip";
            $msg = "Your Trip Started at " . date('h:i a', strtotime($booking->start_time)) . ".Happy Journey!.";

            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['pickup_location'] =  $booking->pickup_location;
            $notification_data['drop_location'] =  $booking->drop_location;
            $notification_data['drop_latitude'] =  $booking->drop_latitude;
            $notification_data['drop_longitude'] =  $booking->drop_longitude;
            $notification_data['car_image'] =  $booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  $booking->car_model;
            $notification_data['driver_name'] =  $booking->driver_name;
            $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)$booking->status;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
            $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
            $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);

            return response()->json([
                "status" => true,
                "message" => "Booking accepted successfully",
                "data" => $booking
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }

    function endRoundTrip($booking_id, $request)
    {
        $setting = Setting::first();
        $booking = Booking::where(['id' => $booking_id])->first();
        $start_date_time = $booking->start_date . " " . $booking->round_trip_start_time;
        $start_time = date('Y-m-d H:i:s', strtotime($start_date_time));
        $round_trip_travel_time = "";
        $end_time = date('Y-m-d H:i:s');
        $start = new DateTime($start_time);
        $end = new DateTime($end_time);
        $interval = $end->diff($start);
        $hr = (int)$interval->format('%h');
        $mint = (int)$interval->format('%i');
        if ($hr) {
            $round_trip_travel_time .= $hr . " hr";
        }
        if ($mint) {
            $round_trip_travel_time .= $mint . " mins";
        }
        $booking_waiting_start_time = $booking->start_date . " " . $booking->first_trip_end_time;
        $booking_waiting_end_time = $booking->start_date . " " . $booking->round_trip_start_time;
        $waiting_start_time = date('Y-m-d H:i:s', strtotime($booking_waiting_start_time));
        $waiting_end_time = date('Y-m-d H:i:s', strtotime($booking_waiting_end_time));

        $waiting_start_time = new DateTime($waiting_start_time);
        $waiting_end_time = new DateTime($waiting_end_time);
        $waiting_interval = $waiting_end_time->diff($waiting_start_time);
        $hr = (int)$waiting_interval->format('%h') * 60;
        $mint = (int)$waiting_interval->format('%i');
        $total_waiting_time_mint = ($hr + $mint);
        $chargeable_waiting_time = 0;
        $waiting_time_charge = 0;
        if ((float)$total_waiting_time_mint > (float)$setting->buffer_time) {

            $chargeable_waiting_time = (float)$total_waiting_time_mint - (float)$setting->buffer_time;
            $waiting_time_charge = (float)$chargeable_waiting_time * (float)$setting->waiting_time_cost;
        }

        $total_price = 0;
        if ((float)$request['distance'] > 0) {

            $total_price = (round((float)$request['distance'] / 1000) * $booking->round_trip_rate_per_km);
        }
        if ($total_price < $booking->round_trip_rate_per_km) {
            $total_price = $booking->round_trip_base_price;
        }
        $total =  (float)$total_price + (float)$booking->total_amount + (float)$booking->waiting_time_charge;
        $booking->update([
            'round_trip_drop_latitude' => $request['drop_latitude'],
            'round_trip_drop_longitude' => $request['drop_longitude'],
            'round_trip_distance' => $request['distance'],
            'round_trip_total_distance' => $request['distance_in_text'],
            'waiting_time_charge_per_minute' => $setting->waiting_time_cost,
            'buffer_time' => $setting->buffer_time,
            'waiting_time' => $total_waiting_time_mint,
            'waiting_time_charge' => $waiting_time_charge,
            'chargeable_waiting_time' => $chargeable_waiting_time,
            'round_trip_travel_time' => $round_trip_travel_time,
            'round_trip_total_amount' => $total_price,
            'total' => $total,
            'end_date' => date('Y-m-d'),
            'end_time' => date('H:i:s'),
            'payment_status' => 1,
            'payment_mode' => 2,
            'round_trip_status' => 3,
            'status' => 4,
        ]);
        return true;
    }
    function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        /* $url = "https://maps.googleapis.com/maps/api/distancematrix/json
  ?destinations=40.659569%2C-73.933783%7C40.729029%2C-73.851524%7C40.6860072%2C-73.6334271%7C40.598566%2C-73.7527626
  &origins=40.6655101%2C-73.89188969999998
  &key=YOUR_API_KEY"; */
        //$earthRadius = 3958; // Radius of the Earth in kilometers
        $earthRadius = 6371; // Radius of the Earth in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c; // Distance in kilometers
        return $distance;
    }
    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 
     *   @bodyParam  distance_in_text string required  Example: 
     *   @bodyParam  distance string required  Example: 
     *   @bodyParam  drop_latitude string required  Example: 
     *   @bodyParam  drop_longitude string required  Example: 
     * @response {
    "status": true,
    "message": "Trip end",
    "data": {
        "id": 2,
        "user_id": 2,
        "driver_id": 4,
        "trip_type": 2,
        "driver_name": "Sumit Saha",
        "driver_phone": "9876765454",
        "customer_name": "Test User",
        "customer_email": "animeshmondal832@gmail.com",
        "customer_phone": "9876545434",
        "start_date": "2025-03-04",
        "end_date": "2025-03-04",
        "date": "2025-03-04",
        "start_time": "10:39:25",
        "end_time": "12:25:17",
        "pickup_location": "howrah",
        "pickup_latitude": "22.5958",
        "pickup_longitude": "88.2636",
        "drop_location": "Sealdah",
        "drop_latitude": "22.5678",
        "drop_longitude": "88.3710",
        "round_trip_pickup_location": "Sealdah",
        "round_trip_pickup_latitude": "22.5678",
        "round_trip_pickup_longitude": "88.3710",
        "round_trip_drop_location": "Horwah",
        "round_trip_drop_latitude": "88.2636",
        "round_trip_drop_longitude": "22.5958",
        "car_type": "1",
        "car_model": "model 2",
        "car_image": "car_model_images/1736319197-7558.webp",
        "base_price": 20,
        "rate_per_km": 10,
        "round_trip_base_price": 20,
        "round_trip_rate_per_km": 10,
        "total_amount": 100,
        "waiting_time": 8,
        "first_trip_end_time": "10:44:09",
        "round_trip_start_time": "10:53:00",
        "buffer_time": null,
        "chargeable_waiting_time": 3,
        "round_trip_distance": 10000,
        "waiting_time_charge": 15,
        "travel_time": 4,
        "round_trip_travel_time": 1,
        "discount": 10,
        "discount_amount": 20,
        "commission_percentage": 12,
        "commission_amount": 21.6,
        "driver_commission": 158.4,
        "distance": 10000,
        "total_distance": "10 km",
        "trip_time": "20 min",
        "otp": "3006",
        "payment_status": 1,
        "payment_mode": 2,
        "status": 4,
        "round_trip_status": 3,
        "round_trip_total_amount": 100,
        "round_trip_total_distance": "10 km",
        "total": 200,
        "created_at": "2025-03-04T05:06:47.000000Z",
        "updated_at": "2025-03-04T06:55:17.000000Z",
        "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-7558.webp",
        "current_status": "Completed Trip",
        "pick_time": "10:39 AM",
        "driver": {
            "id": 4,
            "first_name": "Sumit",
            "last_name": "Saha",
            "name": "Sumit Saha",
            "email": "sumit@test.com",
            "email_verified_at": null,
            "phone": "9876765454",
            "image": null,
            "gender": null,
            "dob": null,
            "otp": "84877",
            "device_token": null,
            "is_verified": 1,
            "active": 1,
            "is_signup_completed": 1,
            "login_status": 1,
            "latitude": null,
            "longitude": null,
            "joining_date": "2025-01-16",
            "is_deleted": 0,
            "created_at": "2025-01-16T05:21:44.000000Z",
            "updated_at": "2025-01-16T05:22:37.000000Z",
            "role_name": "DRIVER",
            "image_path": "http://localhost/quickcab/public/assets/images/user-no-img.png",
            "car": {
                "id": 2,
                "user_id": 4,
                "car_category_id": 1,
                "car_model_id": 2,
                "color_id": 2,
                "registration_no": "983792657",
                "registration_date": "2022-12-02",
                "manufacturing_date": "2020-12-02",
                "fuel_type": 1,
                "certificate_front_image": "car_certificate_images/1736341461-6075.webp",
                "certificate_back_image": "car_certificate_images/1736341461-1584.png",
                "date": "2025-01-16",
                "active": 1,
                "created_at": "2025-01-08T07:34:21.000000Z",
                "updated_at": "2025-01-10T11:23:50.000000Z",
                "certificate_front_image_path": "http://localhost/quickcab/storage/app/public/car_certificate_images/1736341461-6075.webp",
                "certificate_back_image_path": "http://localhost/quickcab/storage/app/public/car_certificate_images/1736341461-1584.png"
            }
        }
    }
}
     */
    public function endTrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "distance" =>  "required|numeric|gt:0",
            "drop_longitude" =>  "required",
            "drop_latitude" =>  "required",
            "distance_in_text" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();
        //$user = User::find(13);
        $setting = Setting::first();
        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 3])->first();
        if ($booking) {
            $customer = User::find($booking->user_id);
            $customer->update(['is_ongoing_trip' => 1]);
            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            if ($booking->trip_type == "2") {
                $this->endRoundTrip($booking->id, $request->all());
                $booking = Booking::where(['id' => $request->booking_id])->first();
                $is_first_ride = Booking::where('user_id', $booking->user_id)->where('status', 4)->count();
                $discount_amount = 0;
                $discount = 0;
                //Check First Ride//
                $total_price = $booking->total;
                if ($is_first_ride == 0 && $setting->first_trip_discount > 0) {
                    $discount = $setting->first_trip_discount;
                    $discount_amount = (((float)$total_price * $setting->first_trip_discount) / 100);
                    $total_price = ((float)$total_price - (float)$discount_amount);
                }
                $setting = Setting::first();
                $commission = 0;
                $commission = (((float)$total_price * (float)$setting->commission_percentage) / 100);
                $driver_commission = ((float)$total_price - (float)$commission);
                $booking->update([
                    'discount' => $discount,
                    'discount_amount' => $discount_amount,
                    'commission_percentage' => $setting->commission_percentage,
                    'commission_amount' => $commission,
                    'driver_commission' => $driver_commission,
                ]);
                BookingCarAsign::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'driver_id' => $booking->driver_id,
                    'status' => 4,
                    'date_time' => date('Y-m-d H:i:s'),
                ]);

                $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id])->first();
                $title =  "Your Trip has Completed.";
                $msg = "Your payable amount ₹" . $booking->total . " to the Driver. Thank You.";

                $notification_data['isAccepted'] = "true";
                $notification_data['id'] =  (string)$booking->id;
                $notification_data['pickup_location'] =  (string)$booking->pickup_location;
                $notification_data['drop_location'] =  (string)$booking->drop_location;
                $notification_data['drop_latitude'] =  (string)$request->drop_latitude;
                $notification_data['drop_longitude'] =  (string)$request->drop_longitude;
                $notification_data['car_image'] =  (string)$booking->image_path;
                $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
                $notification_data['car_model'] =  (string)$booking->car_model;
                $notification_data['driver_name'] =  (string)$booking->driver_name;
                $notification_data['start_date'] =  (string)$booking->start_date;
                $notification_data['start_time'] =  (string)$booking->start_time;
                $notification_data['base_price'] =  (string)$booking->base_price;
                $notification_data['rate_per_km'] =  (string)$booking->rate_per_km;
                $notification_data['distance'] =  (string)$booking->distance . " KM";
                $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
                $notification_data['driver_phone'] =  (string)$booking->driver_phone;
                $notification_data['total_amount'] =  (string)$booking->total_amount;
                $notification_data['total'] =  (string)$booking->total;
                $notification_data['status'] =  (string)$booking->status;
                $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
                $notification_data['rating_count'] =  (string)$rating_count;
                $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
                $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
                $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
                //$this->sendNotification($booking->user_id, $title, $msg);
                //$this->sendNotification($booking->user_id, $title, $msg);
                //$this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
                return response()->json([
                    "status" => true,
                    "message" => "Trip end",
                    "data" => $booking
                ]);
            } else {


                $total_price = 0;
                $total_price = ($request->distance  * $booking->rate_per_km);
                if ((float)$total_price < $booking->base_price) {
                    $total_price = $booking->base_price;
                }
                $total_price = round($total_price);
                $is_first_ride = Booking::where('user_id', $booking->user_id)->where('status', 4)->count();
                $discount_amount = 0;
                $discount = 0;
                //Check First Ride//
                if ($is_first_ride == 0 && $setting->first_trip_discount > 0) {
                    $discount = $setting->first_trip_discount;
                    $discount_amount = (((float)$total_price * $setting->first_trip_discount) / 100);
                    $total_price = ((float)$total_price - (float)$discount_amount);
                }
                $setting = Setting::first();
                $commission = 0;
                $commission = (((float)$total_price * (float)$setting->commission_percentage) / 100);
                $driver_commission = ((float)$total_price - (float)$commission);
                $travel_time = null;
                if ($booking->start_date) {

                    $start_date_time = $booking->start_date . " " . $booking->start_time;
                    $start_time = date('Y-m-d H:i:s', strtotime($start_date_time));
                    $end_time = date('Y-m-d H:i:s');
                    $start = new DateTime($start_time);
                    $end = new DateTime($end_time);
                    $interval = $end->diff($start);
                    $hr = (int)$interval->format('%h');
                    $mint = (int)$interval->format('%i');
                    if ($hr) {
                        $travel_time .= $hr . " hr";
                    }
                    if ($mint) {
                        $travel_time .= $mint . " mins";
                    }
                }
                $booking->update([
                    'drop_latitude' => $request->drop_latitude,
                    'drop_longitude' => $request->drop_longitude,
                    'distance' => $request->distance,
                    'total_distance' => $request->distance_in_text,
                    'discount' => $discount,
                    'discount_amount' => $discount_amount,
                    'end_date' => date('Y-m-d'),
                    'end_time' => date('H:i:s'),
                    'total_amount' => $total_price,
                    'total' => $total_price,
                    'travel_time' => $travel_time,
                    'payment_status' => 1,
                    'commission_percentage' => $setting->commission_percentage,
                    'commission_amount' => $commission,
                    'driver_commission' => $driver_commission,
                    'payment_mode' => 2,
                    'status' => 4,
                ]);
                BookingCarAsign::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'driver_id' => $booking->driver_id,
                    'status' => 4,
                    'date_time' => date('Y-m-d H:i:s'),
                ]);
                /*  $data['id'] = $booking->id;
            Mail::to($booking->customer_email)->send(new TripEndEmail($data)); */
            $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id])->first();
                $title =  "Your Trip has Completed.";
                $msg = "Your payable amount ₹" . $booking->total . " to the Driver. Thank You.";

                $notification_data['isAccepted'] = "true";
                $notification_data['id'] =  (string)$booking->id;
                $notification_data['pickup_location'] =  (string)$booking->pickup_location;
                $notification_data['drop_location'] =  (string)$booking->drop_location;
                $notification_data['drop_latitude'] =  (string)$booking->drop_latitude;
                $notification_data['drop_longitude'] =  (string)$booking->drop_longitude;
                $notification_data['car_image'] =  (string)$booking->image_path;
                $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
                $notification_data['car_model'] =  (string)$booking->car_model;
                $notification_data['driver_name'] =  (string)$booking->driver_name;
                $notification_data['start_date'] =  (string)$booking->start_date;
                $notification_data['start_time'] =  (string)$booking->start_time;
                $notification_data['base_price'] =  (string)$booking->base_price;
                $notification_data['rate_per_km'] =  (string)$booking->rate_per_km;
                $notification_data['distance'] =  (string)$booking->distance . " KM";
                $notification_data['registration_no'] =  (string)$booking->driver->car->registration_no ?? "";
                $notification_data['driver_phone'] =  (string)$booking->driver_phone;
                $notification_data['total_amount'] =  (string)$booking->total_amount;
                $notification_data['total'] =  (string)$booking->total;
                $notification_data['status'] =  (string)"4";
                $notification_data['current_status'] =  (string)"4";
                $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
                $notification_data['rating_count'] =  (string)$rating_count;
                $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
                $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
                $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
                //$this->sendNotification($booking->user_id, $title, $msg);
                //$this->sendNotification($booking->user_id, $title, $msg);
                //$this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
                return response()->json([
                    "status" => true,
                    "message" => "Trip end",
                    "data" => $booking
                ]);
            }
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

        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id])->whereIn('status', [1, 2])->first();
        if ($booking) {
            $booking->update(['status' => 6]);

            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'driver_id' => $booking->driver_id,
                'status' => 6,
                'date_time' => date('Y-m-d H:i:s'),
            ]);
            $title =  "Booking Cancelled";
            $msg = "Sorry! Your Trip has been Cancelled by the Driver";

            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            $title =  "Ride Request Accepted";
            $msg = "Driver Accepted your Ride Request and is on the way for pickup.";
            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['pickup_location'] =  $booking->pickup_location;
            $notification_data['drop_location'] =  $booking->drop_location;
            $notification_data['car_image'] =  $booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  $booking->car_model;
            $notification_data['driver_name'] =  $booking->driver_name;
            $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)$booking->status;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
            $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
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

    public function ignoreTrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $setting = Setting::first();
        $booking = Booking::where(['id' => $request->booking_id])->whereIn('status', [0, 1])->first();
        if ($booking) {
            $booking->update([
                'status' => 0
            ]);
            $user = User::find($booking->user->id);
            BookingCarAsign::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'driver_id' => $booking->driver_id,
                'status' => 6,
                'date_time' => date('Y-m-d H:i:s'),
            ]);


            if ($booking) {

                $title =  "Ignore Booking Request";
                $msg = "Driver ignore your trip. Please try again";

                $notification_data['id'] =  (string)$booking->id;
                $notification_data['status'] =  (string)$booking->status;
                $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);

                return response()->json([
                    "status" => true,
                    "message" => "Trip rignore",
                    "data" => $booking
                ]);
            } else {
                return response()->json([
                    "status" => false,
                    "message" => "Booking not found",
                ]);
            }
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
                "start_date": null,
                "start_time": null,
                "total_amount": 30,
                "date": "2025-01-15",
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

        $offset = 0;
        if ($request->offset > 0) {
            $offset = $limit * ($request->offset - 1);
        }

        if ($request->limit)
            $limit = $request->limit;

        $user = Auth::user();

        $query = Booking::withCount('review')->where('driver_id',  $user->id)->latest();
        if ($request->search_name) {
            $name = $request->search_name;
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }

        if ($request->from_date) {
            $date['form_date'] = $request->from_date;
            $query->where(DB::raw("DATE(start_date)"), '>=', date('Y-m-d', strtotime($date['form_date'])));
        }
        if ($request->to_date) {
            $date['to_date'] = $request->to_date;
            $query->where(DB::raw("DATE(start_date)"), '<=', date('Y-m-d', strtotime($date['to_date'])));
        }

        if ($request->search_status)
            $query->whereIn('status', $request->search_status);

        $bookings = $query->offset($offset)->limit($limit)->get();

        return response()->json([
            "status" => true,
            "message" => "Trip History",
            "data" => $bookings,
            "request_data" => $request->all(),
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
        $booking = Booking::with("user:id,image")->where(['id' => $request->booking_id, 'driver_id' => $user->id])->first();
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
     *   @bodyParam  search_name string required  Example: 
     *   @bodyParam  from_date string required  Example: 2025--01-10
     *   @bodyParam  to_date string required  Example: 2025--01-12
     *   @bodyParam  search_status string required  Example: 
     * @response  {
    "status": true,
    "message": "Today Sales",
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
            "start_date": null,
            "start_time": null,
            "date": "2025-01-15",
            "status": 4,
            "distance": 3000,
            "total_amount": 30,
            "review_count": 1,
            "image_path": null,
            "current_status": "Completed Trip"
        }
    ],
    "total_fare": 30,
    "total_distace": "3 KMs"
}
     */

    public function todaySales(Request $request)
    {

        $offset = 0;
        $limit = 10;

        if ($request->offset)
            $offset = $request->offset;

        if ($request->limit)
            $limit = $request->limit;

        $user = Auth::user();
        $today = date('Y-m-d');
        $total_commission = Booking::where('driver_id',  $user->id)->where('status', 4)->where('date', $today)->sum('commission_amount');
        $query = Booking::select('id', 'user_id', 'driver_id', 'trip_type', 'driver_name', 'driver_phone', 'customer_name', 'customer_email', 'customer_phone', 'pickup_location', 'drop_location', 'start_date', 'start_time', 'date', 'status', 'distance', 'total_amount')->withCount('review')->where('driver_id',  $user->id)->where('date', $today)->where('status', 4);
        if ($request->search_name) {
            $name = $request->search_name;
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }


        $bookings = $query->offset($offset)->limit($limit)->get();
        $distance = $bookings->sum('distance');
        $total_fare = $bookings->sum('total_amount');
        //$total_commission = $bookings->sum('driver_commission');
        $total_distace = "";
        if ((float)$distance > 0)
            $total_distace = round(((float)$distance / 1000), 2) . " KMs";


        return response()->json([
            "status" => true,
            "message" => "Today Sales",
            "data" => $bookings,
            "total_fare" => $total_fare,
            "total_distace" => $total_distace,
            "total_commission" => $total_commission,
        ]);
    }

    public function bookingDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $booking = Booking::where(['id' => $request->booking_id])->first();
        $total_price = 0;
                $total_price = ($request->distance  * $booking->rate_per_km);
                if ($total_price < $booking->base_price) {
                    $total_price = $booking->base_price;
                }
        return response()->json([
            "status" => true,
            "message" => "Booking Deleted",
            "data" => $total_price
        ]);
    }

    /** 
     * @authenticated
     *   @bodyParam  booking_id string required  Example: 
     *   @bodyParam  distance string required  Example: 
     *   @bodyParam  drop_latitude string required  Example: 
     *   @bodyParam  drop_longitude string required  Example: 
     * @response  {
    "status": true,
    "message": "First Trip Complete",
    "data": {
        "id": 2,
        "user_id": 2,
        "driver_id": 4,
        "trip_type": 2,
        "driver_name": "Sumit Saha",
        "driver_phone": "9876765454",
        "customer_name": "Test User",
        "customer_email": "animeshmondal832@gmail.com",
        "customer_phone": "9876545434",
        "start_date": "2025-03-04",
        "end_date": null,
        "date": "2025-03-04",
        "start_time": "10:39:25",
        "end_time": null,
        "pickup_location": "howrah",
        "pickup_latitude": "22.5958",
        "pickup_longitude": "88.2636",
        "drop_location": "Sealdah",
        "drop_latitude": "22.5678",
        "drop_longitude": "88.3710",
        "round_trip_pickup_location": "Sealdah",
        "round_trip_pickup_latitude": "22.5678",
        "round_trip_pickup_longitude": "88.3710",
        "round_trip_drop_location": "howrah",
        "round_trip_drop_latitude": "22.5958",
        "round_trip_drop_longitude": "88.2636",
        "car_type": "1",
        "car_model": "model 2",
        "car_image": "car_model_images/1736319197-7558.webp",
        "base_price": 20,
        "rate_per_km": 10,
        "round_trip_base_price": 20,
        "round_trip_rate_per_km": 10,
        "total_amount": 100,
        "waiting_time": null,
        "first_trip_end_time": "10:44:09",
        "round_trip_start_time": null,
        "buffer_time": null,
        "chargeable_waiting_time": null,
        "round_trip_distance": null,
        "waiting_time_charge": null,
        "travel_time": 4,
        "discount": 0,
        "discount_amount": 0,
        "commission_percentage": null,
        "commission_amount": null,
        "driver_commission": null,
        "distance": 10000,
        "total_distance": "10 km",
        "trip_time": "20 min",
        "otp": null,
        "payment_status": 0,
        "payment_mode": null,
        "status": 3,
        "round_trip_status": 1,
        "created_at": "2025-03-04T05:06:47.000000Z",
        "updated_at": "2025-03-04T05:14:09.000000Z",
        "image_path": "http://localhost/quickcab/storage/app/public/car_model_images/1736319197-7558.webp",
        "current_status": "On Trip",
        "pick_time": "10:39 AM"
    }
}
     */

    public function firstRoundTripComplete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "distance" =>  "required",
            "drop_latitude" =>  "required",
            "drop_longitude" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();

        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id])->where('status', 3)->first();
        if ($booking) {
            $total_price = 0;
            $total_price = (round($request->distance / 1000) * $booking->rate_per_km);
            if ($total_price < $booking->rate_per_km) {
                $total_price = $booking->base_price;
            }
            $travel_time = "";
            $start_date_time = $booking->start_date . " " . $booking->start_time;
            $start_time = date('Y-m-d H:i:s', strtotime($start_date_time));
            $end_time = date('Y-m-d H:i:s');
            $start = new DateTime($start_time);
            $end = new DateTime($end_time);
            $interval = $end->diff($start);
            $hr = (int)$interval->format('%h');
            $mint = (int)$interval->format('%i');
            if ($hr) {
                $travel_time .= $hr . " hr";
            }
            if ($mint) {
                $travel_time .= $mint . " mins";
            }
            $booking->update([
                'first_trip_end_time' => date('H:i:s'),
                'drop_latitude' => $request->drop_latitude,
                'drop_longitude' => $request->drop_longitude,
                'total_amount' => $total_price,
                'travel_time' => $travel_time,
                'round_trip_status' => 1,
            ]);

            $title =  "Your Trip One has Completed.";
            $msg = "Driver waiting for your round trip. Thank You.";

            $this->sendNotification($booking->user_id, $title, $msg);
            $booking = Booking::find($request->booking_id);
            return response()->json([
                "status" => true,
                "message" => "First Trip Complete",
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
     *   @bodyParam  round_trip_pickup_location string required  Example: 
     *   @bodyParam  round_trip_pickup_latitude string required  Example: 
     *   @bodyParam  round_trip_pickup_longitude string required  Example: 
     *   @bodyParam  round_trip_drop_location string required  Example: 
     *   @bodyParam  round_trip_drop_latitude string required  Example: 
     *   @bodyParam  round_trip_drop_longitude string required  Example: 
     *   @bodyParam  round_trip_distance string required  Example: 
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

    public function startRoundTrip(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
            "round_trip_pickup_location" =>  "required",
            "round_trip_pickup_latitude" =>  "required",
            "round_trip_pickup_longitude" =>  "required",
            "round_trip_drop_location" =>  "required",
            "round_trip_drop_latitude" =>  "required",
            "round_trip_drop_longitude" =>  "required",
            "round_trip_distance" =>  "required",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = Auth::user();

        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 3, 'round_trip_status' => 1, 'trip_type' => 2])->first();
        if ($booking) {
            $time = '2025-01-01 ' . date('H:i:s');
            $search_date_time = date('Y-m-d H:i:s', strtotime($time));
            $car_price = CarCategoryPrice::where('car_category_id', $booking->car_category_id)->WhereRaw(
                'TIMESTAMP(`start_date`,`start_time`) <= ?',
                $search_date_time
            )->WhereRaw(
                'TIMESTAMP(`end_date`,`end_time`) >= ?',
                $search_date_time
            )->first();
            if (is_null($car_price)) {
                $car_price = CarCategoryPrice::where('car_category_id', $booking->car_category_id)->latest()->first();
            }
            $booking->update([
                'round_trip_start_time' => date('H:i:s'),
                'round_trip_pickup_location' => $request->round_trip_pickup_location,
                'round_trip_pickup_latitude' => $request->round_trip_pickup_latitude,
                'round_trip_pickup_longitude' => $request->round_trip_pickup_longitude,
                'round_trip_drop_location' => $request->round_trip_drop_location,
                'round_trip_drop_latitude' => $request->round_trip_drop_latitude,
                'round_trip_drop_longitude' => $request->round_trip_drop_longitude,
                'round_trip_distance' => $request->round_trip_distance,
                'round_trip_base_price' => $car_price->base_price,
                'round_trip_rate_per_km' => $car_price->price_per_km,
                'round_trip_status' => 2,
            ]);

            $title =  "Your Trip One has Completed.";
            $msg = "Driver waiting for your round trip. Thank You.";

            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $driver_location = DriverLocationTrack::where('driver_id', $booking->driver_id)->latest()->first();
            $title =  "Ride Request Accepted";
            $msg = "Driver Accepted your Ride Request and is on the way for pickup.";
            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['pickup_location'] =  $booking->pickup_location;
            $notification_data['drop_location'] =  $booking->drop_location;
            $notification_data['car_image'] =  $booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  $booking->car_model;
            $notification_data['driver_name'] =  $booking->driver_name;
            $notification_data['registration_no'] =  $booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)$booking->status;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            $notification_data['driver_latitude'] =  (string)$driver_location->latitude;
            $notification_data['driver_longitude'] =  (string)$driver_location->longitude;
            $this->sendUserNotification($booking->user_id, $title, $msg, $notification_data);
            $booking = Booking::find($request->booking_id);
            return response()->json([
                "status" => true,
                "message" => "Second trip started",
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

    public function sendRoundTripStartOtp(Request $request)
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

        $booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 3, 'round_trip_status' => 1, 'trip_type' => 2])->first();
        if ($booking) {
            $otp = rand(1000, 9999);
            $phone_no = $booking->customer_phone;
            $template_id = "1707173875386140557";
            $message = "Dear user, your One Time Password for Quick Cab is " . $otp . ". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
            $response = $this->SendOtp($phone_no, $template_id, $message);

            $booking->update([
                'otp' => $otp,
            ]);

            return response()->json([
                "status" => true,
                "message" => "OTP send successfully",
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Booking not found",
            ]);
        }
    }

    public function bookingAcceptTest(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "booking_id" =>  "required|exists:bookings,id",
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            foreach ($errors as $error)
                return response()->json(['status' => false, "message" =>  $error]);
        }

        $user = User::find(20);

        $booking = Booking::where(['id' => $request->booking_id])->first();
        //$booking = Booking::where(['id' => $request->booking_id, 'driver_id' => $user->id, 'status' => 1])->first();
        if ($booking) {
            $otp = rand(1000, 9999);

            $data['id'] = $booking->id;
            $data['otp'] = $otp;
            $booking->update(['otp' => $otp]);
            $phone_no = $booking->customer_phone;
            $template_id = "1707173875386140557";
            $message = "Dear user, your One Time Password for Quick Cab is " . $otp . ". Please do not share with anyone. -Quick Cab Taxi Service. https://quickcabtaxiservice.com";
            $response = $this->SendOtp($phone_no, $template_id, $message);
            // Mail::to($booking->customer_email)->send(new TripRequestEmail($data));
            $driver_rating = BookingReview::where('driver_id', $booking->driver_id)->avg('rating');
            $rating_count = BookingReview::where('driver_id', $booking->driver_id)->count();
            $title =  "Ride Request Accepted";
            $msg = "Driver Accepted your Ride Request and is on the way for pickup.";
            $notification_data['isAccepted'] = "true";
            $notification_data['id'] =  (string)$booking->id;
            $notification_data['trip_type'] =  (string)$booking->trip_type;
            $notification_data['otp'] =  (string)$otp;
            $notification_data['pickup_location'] =   (string)$booking->pickup_location;
            $notification_data['drop_location'] =  (string)$booking->drop_location;
            $notification_data['car_image'] =  (string)$booking->image_path;
            $notification_data['car_type_image_path'] =  (string)$booking->car_model_name->car_type->image_path;
            $notification_data['car_model'] =  (string)$booking->car_model;
            $notification_data['driver_name'] =  (string)$booking->driver_name;
            $notification_data['registration_no'] =  (string)$booking->driver->car->registration_no ?? "";
            $notification_data['driver_phone'] =  (string)$booking->driver_phone;
            $notification_data['total_amount'] =  (string)$booking->total_amount;
            $notification_data['total'] =  (string)$booking->total;
            $notification_data['status'] =  (string)$booking->status;
            $notification_data['driver_rating'] =  (string)round($driver_rating, 1);
            $notification_data['rating_count'] =  (string)$rating_count;
            //$this->sendNotification($booking->user_id, $title, $msg);
            $this->sendUserNotification($user->id, $title, $msg, $notification_data);

            return response()->json([
                "status" => true,
                "message" => "Booking accepted successfully",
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
     *   @bodyParam  search_name string required  Example: 
     *   @bodyParam  from_date string required  Example: 2025--01-10
     *   @bodyParam  to_date string required  Example: 2025--01-12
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
                "start_date": null,
                "start_time": null,
                "total_amount": 30,
                "date": "2025-01-15",
                "status": 4,
                "review_count": 1,
                "image_path": null,
                "current_status": "Completed Trip"
            }
        ]
    }
     */

    public function paymentHistory(Request $request)
    {
        $offset = 0;
        $limit = 10;

        $offset = 0;
        if ($request->offset > 0) {
            $offset = $limit * ($request->offset - 1);
        }

        if ($request->limit)
            $limit = $request->limit;

        $user = Auth::user();

        $query = Booking::where('driver_id',  $user->id)->where('status', 4)->latest();
        if ($request->search_name) {
            $name = $request->search_name;
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }

        if ($request->from_date) {
            $date['form_date'] = $request->from_date;
            $query->where(DB::raw("DATE(start_date)"), '>=', date('Y-m-d', strtotime($date['form_date'])));
        }
        if ($request->to_date) {
            $date['to_date'] = $request->to_date;
            $query->where(DB::raw("DATE(start_date)"), '<=', date('Y-m-d', strtotime($date['to_date'])));
        }

        $bookings = $query->offset($offset)->limit($limit)->get();

        $data = $bookings->map(function ($booking) {

            return [
                'id' => $booking->id,
                'customer_name' => $booking->customer_name,
                'date' => $booking->start_date,
                'time' => $booking->start_time,
                'total_distance' => $booking->total_distance,
                'total' => $booking->total,
            ];
        });

        return response()->json([
            "status" => true,
            "message" => "Payment History",
            "data" => $bookings
        ]);
    }
    /** 
     * @authenticated
     *   @bodyParam  search_name string required  Example: 
     *   @bodyParam  from_date string required  Example: 2025--01-10
     *   @bodyParam  to_date string required  Example: 2025--01-12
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
                "start_date": null,
                "start_time": null,
                "total_amount": 30,
                "date": "2025-01-15",
                "status": 4,
                "review_count": 1,
                "image_path": null,
                "current_status": "Completed Trip"
            }
        ]
    }
     */

    public function commissionHistory(Request $request)
    {
        $offset = 0;
        $limit = 10;

        $offset = 0;
        if ($request->offset > 0) {
            $offset = $limit * ($request->offset - 1);
        }

        if ($request->limit)
            $limit = $request->limit;

        $user = Auth::user();

        $total_commission = Booking::where('driver_id',  $user->id)->where('status', 4)->sum('commission_amount');
        $query = Booking::where('driver_id',  $user->id)->where('status', 4)->latest();
        if ($request->search_name) {
            $name = $request->search_name;
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search_name . '%');
            });
        }

        if ($request->from_date) {
            $date['form_date'] = $request->from_date;
            $query->where(DB::raw("DATE(start_date)"), '>=', date('Y-m-d', strtotime($date['form_date'])));
        }
        if ($request->to_date) {
            $date['to_date'] = $request->to_date;
            $query->where(DB::raw("DATE(start_date)"), '<=', date('Y-m-d', strtotime($date['to_date'])));
        }

        $bookings = $query->offset($offset)->limit($limit)->get();

        $data = $bookings->map(function ($booking) {

            return [
                'id' => $booking->id,
                'customer_name' => $booking->customer_name,
                'date' => $booking->start_date,
                'time' => $booking->start_time,
                'total_distance' => $booking->total_distance,
                'total' => $booking->total,
                'commission_amount' => $booking->commission_amount,
            ];
        });

        return response()->json([
            "status" => true,
            "message" => "Commission History",
            "data" => $data,
            "total_commission" => $total_commission,
        ]);
    }
}
