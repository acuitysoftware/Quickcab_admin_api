<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLastLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'latitude',
        'longitude',
        'date',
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
