<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seopage extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_keyword',
        'meta_desc',
        'head_code',
        'body_code'
    ];
}