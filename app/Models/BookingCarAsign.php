<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingCarAsign extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'user_id',
        'driver_id',
        'status',
        'date_time',
    ];

   
    public function driver()
    {
        return $this->belongsTo(User::class,'driver_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
