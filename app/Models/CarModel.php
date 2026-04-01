<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_category_id',
        'car_category_id',
        'model_name',
        'image',
        'description',
        'active'
    ];

    protected $appends = [
        'image_path',
    ];
    public function car_type()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }

    public function getImagePathAttribute()
    {
        if($this->image)
        {

            return url('storage/app/public/').'/'.$this->image;
        }
        else{
            return null;
        }
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }
}
