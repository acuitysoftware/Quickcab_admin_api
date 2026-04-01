<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'sub_title',
        'description',
        'image',
        'file_type',
        'active'
    ];

    protected $appends = [
        'image_path',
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
}
