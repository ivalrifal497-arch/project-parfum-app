<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfume extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category',
        'description',
        'price',
        'volume',
        'gender',
        'image_url'
    ];
}
