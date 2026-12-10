<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'title',
        'designation',
        'display_img',
        'display_img_alt',
        'rating',
        'review',
        'status'
    ];
}