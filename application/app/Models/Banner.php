<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';

    protected $fillable = [
        'title',
        'sub_title',
        'link',
        'banner_img',
        'banner_img_alt',
        'sort_order',
        'status',
    ];
}

