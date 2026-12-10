<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medialibrary extends Model
{
    protected $table = 'media_library';

    protected $fillable = [
        'title',
        'category_id',
        'display_img',
        'display_img_alt',
        'content',
        'status'
    ];
}