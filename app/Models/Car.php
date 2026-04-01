<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_category_id',
        'car_model_id',
        'color_id',
        'registration_no',
        'registration_date',
        'manufacturing_date',
        'fuel_type',
        'certificate_front_image',
        'certificate_back_image',
        'date',
        'active'
    ];

    protected $appends = [
        'certificate_front_image_path', 'certificate_back_image_path'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function car_type()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }
    public function car_model()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function getCertificateFrontImagePathAttribute()
    {
        if($this->certificate_front_image)
        {

            return url('storage/app/public/').'/'.$this->certificate_front_image;
        }
        else{
            return null;
        }
    }
    public function getCertificateBackImagePathAttribute()
    {
        if($this->certificate_back_image)
        {

            return url('storage/app/public/').'/'.$this->certificate_back_image;
        }
        else{
            return null;
        }
    }
}
