<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityCategory extends Model
{
    protected $fillable=[
        'city',
        'slug'
    ];

    public function articles(){
        // return $this->hasMany(Article::class);
        return $this->hasMany(Article::class, 'city_category_id');
    }
}
