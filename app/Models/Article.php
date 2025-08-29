<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CityCategory;

class Article extends Model
{
    protected $fillable = [
        'city_category_id',
        'title',
        'slug',
        'thumbnail',
        'content',
        'latitude',
        'longitude',
        'is_featured',
    ];

    public function cityCategory(){
        return $this->belongsTo(CityCategory::class, 'city_category_id');
    }

    public function banner(){
        return $this->hasOne(Banner::class);
    }
}
