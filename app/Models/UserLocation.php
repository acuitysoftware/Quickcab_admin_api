<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trip_type',
        'pickup_location',
        'pickup_latitude',
        'pickup_longitude',
        'drop_location',
        'drop_latitude',
        'drop_longitude',
        'otp',
        'trip_time',
        'distance',
        'distance_in_text',
        'date',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
