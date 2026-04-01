<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'ride_id',
        'user_id',
        'driver_id',
        'trip_type',
        'driver_name',
        'driver_phone',
        'customer_name',
        'customer_email',
        'customer_phone',
        'start_date',
        'end_date',
        'date',
        'start_time',
        'end_time',
        'car_model_id',
        'pickup_location',
        'pickup_latitude',
        'pickup_longitude',
        'drop_location',
        'drop_latitude',
        'drop_longitude',
        'round_trip_pickup_location',
        'round_trip_pickup_latitude',
        'round_trip_pickup_longitude',
        'round_trip_drop_location',
        'round_trip_drop_latitude',
        'round_trip_drop_longitude',
        'car_type',
        'car_model',
        'car_image',
        'base_price',
        'rate_per_km',
        'round_trip_base_price',
        'round_trip_rate_per_km',
        'waiting_time_charge_per_minute',
        'total_amount',
        'distance',
        'total_distance',
        'waiting_time',
        'first_trip_end_time',
        'round_trip_start_time',
        'waiting_time_charge',
        'travel_time',
        'round_trip_travel_time',
        'round_trip_total_distance',
        'chargeable_waiting_time',
        'buffer_time',
        'round_trip_total_amount',
        'round_trip_distance',
        'discount',
        'discount_amount',
        'commission_percentage',
        'commission_amount',
        'total',
        'driver_commission',
        'trip_time',
        'otp',
        'payment_status',
        'payment_mode',
        'status',
        'round_trip_status',
    ];

    public function car_model_name()
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function driver()
    {
        return $this->belongsTo(User::class,'driver_id', 'id');
    }
  
    public function review()
    {
        return $this->hasOne(BookingReview::class);
    }

    protected $appends = [
        'image_path', 'current_status', 'pick_time'
    ];

    public function getPickTimeAttribute(){
        $time = "";
        $pick_time_data = BookingCarAsign::where('booking_id', $this->id)->where('status',3)->first();
        if(isset($pick_time_data->date_time))
        {
            $time = date('H:i A',strtotime($pick_time_data->date_time));

        }
        return $time;
    }
    public function getCurrentStatusAttribute()
    {
        $data = "";
        if($this->status == "1")
            $data = "New Trip Request";
        else if($this->status == "2")
            $data = "Accepted Trip";
        else if($this->status == "3")
            $data = "On Trip";
        else if($this->status == "4")
            $data = "Completed Trip";
        else if($this->status == "5")
            $data = "Cancelled by User";
        else if($this->status == "6")
            $data = "Refused Driver";

        return $data;
    }
    public function getImagePathAttribute()
    {
        if($this->car_image)
        {

            return url('storage/app/public/').'/'.$this->car_image;
        }
        else{
            return null;
        }
    }
}
