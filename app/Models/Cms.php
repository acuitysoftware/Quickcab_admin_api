<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cms extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_name',
        'slug',
        'title',
        'title_2',
        'title_3',
        'title_4',
        'title_5',
        'title_6',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
        'image_5',
        'image_6',
        'description',
        'description_2',
        'description_3',
        'description_4',
        'description_5',
        'description_6',
        'video_link',
        'active'
    ];

    /* protected $appends = [
        'image_1_path', 'image_2_path','image_3_path'
    ];

    public function getImage1PathAttribute()
    {
        if($this->image_1)
        {

            return url('storage/app/public/').'/'.$this->image_1;
        }
        else{
            return null;
        }
    }
    public function getImage2PathAttribute()
    {
        if($this->image_2)
        {

            return url('storage/app/public/').'/'.$this->image_2;
        }
        else{
            return null;
        }
    }
    public function getImage3PathAttribute()
    {
        if($this->image_3)
        {

            return url('storage/app/public/').'/'.$this->image_3;
        }
        else{
            return null;
        }
    } */
}
