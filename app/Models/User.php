<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'otp',
        'phone',
        'image',
        'active',
        'latitude',
        'longitude',
        'device_token',
        'dob',
        'gender',
        'login_status',
        'is_ongoing_trip',
        'joining_date',
        'is_signup_completed',
        'is_verified',
        'is_deleted',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = [
        'role_name', 'image_path'
    ];

    public function getRoleNameAttribute()
    {
        if($this->roles()->exists())
            return $this->roles()->first()->name;
        else
            return 0;
    }

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function getImagePathAttribute()
    {
        if($this->image)
        {

            return url('storage/app/public/').'/'.$this->image;
        }
        else{
            return url('public/assets/images/user-no-img.png');
        }
    }

    public function drivingLicence()
    {
        return $this->hasOne(DrivingLicence::class);
    }
    public function car()
    {
        return $this->hasOne(Car::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'driver_id','id');
    }
    public function user_bookings()
    {
        return $this->hasMany(Booking::class, 'user_id','id');
    }
    public function reviews()
    {
        return $this->hasMany(BookingReview::class, 'driver_id','id');
    }

    public function driver_last_location()
    {
        $today = date('Y-m-d');
        return $this->hasOne(DriverLocationTrack::class, 'driver_id')->whereDate('date_time', $today)->latest();
    }
    
}
