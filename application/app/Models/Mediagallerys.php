<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mediagallerys extends Model
{
    protected $fillable = [
        'title',
        'display_img',
        'display_img_alt',
        'status'
    ];
}