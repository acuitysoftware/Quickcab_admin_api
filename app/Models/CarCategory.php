<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'slider_image',
        'active'
    ];

    protected $appends = [
        'image_path', 'slider_image_path', 'thumbnail'
    ];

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
    public function getThumbnailAttribute()
    {
        if($this->image)
        {

            return url('storage/app/public/imgs/').'/'.$this->image;
        }
        else{
            return null;
        }
    }

    
    public function getSliderImagePathAttribute()
    {
        if($this->slider_image)
        {

            return url('storage/app/public/').'/'.$this->slider_image;
        }
        else{
            return null;
        }
    }

    public function prices()
    {
        return $this->hasMany(CarCategoryPrice::class);
    }
    public function car_models()
    {
        return $this->hasMany(CarModel::class);
    }
    public function active_car_models()
    {
        return $this->hasMany(CarModel::class)->where('active', 1);
    }
}
