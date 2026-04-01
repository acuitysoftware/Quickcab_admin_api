<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;
    protected $fillable = [
        'page_name',
        'slug',
        'banner_text',
        'banner',
        'active'
    ];

    protected $appends = [
        'image_path',
    ];

    public function getImagePathAttribute()
    {
        if($this->banner)
        {

            return url('storage/app/public/').'/'.$this->banner;
        }
        else{
            return url('public/assets/images/banner.png');
        }
    }
}
