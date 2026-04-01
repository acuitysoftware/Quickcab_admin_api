<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarCategoryPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_category_id',
        'base_price',
        'price_per_km',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'active'
    ];
}
