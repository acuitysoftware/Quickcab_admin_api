<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocationTrack extends Model
{
    use HasFactory;
    protected $fillable = [
        'driver_id',
        'latitude',
        'longitude',
        'status',
        'date_time',
    ];

    public function scopeDriver($query, $search_driver_id)
    {
        return $query->where('driver_id', $search_driver_id);
    }

    public function driver()
    {
        return $this->belongsTo(User::class,'driver_id');
    }
}
