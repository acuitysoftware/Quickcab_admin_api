<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DrivingLicence extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'licence_no',
        'licence_front_image',
        'licence_back_image',
        'date',
        'active'
    ];

    protected $appends = [
        'licence_front_image_path', 'licence_back_image_path'
    ];

    public function getLicenceFrontImagePathAttribute()
    {
        if($this->licence_front_image)
        {

            return url('storage/app/public/').'/'.$this->licence_front_image;
        }
        else{
            return null;
        }
    }
    public function getLicenceBackImagePathAttribute()
    {
        if($this->licence_back_image)
        {

            return url('storage/app/public/').'/'.$this->licence_back_image;
        }
        else{
            return null;
        }
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
