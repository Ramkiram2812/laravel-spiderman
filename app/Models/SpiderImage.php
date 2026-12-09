<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpiderImage extends Model
{
    protected $fillable = [
        'image_name',
        'image_path'
    ];
}