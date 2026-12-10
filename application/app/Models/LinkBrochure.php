<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LinkBrochure extends Model
{
    protected $table = 'link_brochures';

    protected $fillable = [
        'title',
        'category_id',
        'link',
        'brochure',
    ];
}


