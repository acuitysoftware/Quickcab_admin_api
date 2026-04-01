<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = [
        'logo_path', 'cover_image_path'
    ];

    public function getLogoPathAttribute()
    {
        if($this->logo)
        {

            return url('storage/app/public/').'/'.$this->logo;
        }
        else{
            return url('public/assets/images/logo.png');
        }
    }

  
    public function getCoverImagePathAttribute()
    {
        if($this->cover_image)
        {

            return url('storage/app/public/').'/'.$this->cover_image;
        }
        else{
            return null;
        }
    }
}
