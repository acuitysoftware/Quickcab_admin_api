<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_category_id',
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

    public function car_type()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }

    public function car_models()
    {
        return $this->hasMany(CarModel::class, 'car_category_id');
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
}
