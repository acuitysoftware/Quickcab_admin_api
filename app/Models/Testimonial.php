<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'designation',
        'rating',
        'active'
    ];

    public function setNameAttribute($name)
    {
        $this->attributes['name'] = ucwords($name);
    }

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
