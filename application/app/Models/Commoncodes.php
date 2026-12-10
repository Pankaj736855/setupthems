<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commoncodes extends Model
{
    protected $fillable = [
        'head_codes',
        'body_codes',
        'copyright',
        'footer_tag_line',
    ];
}