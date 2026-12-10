<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sociallinks extends Model
{
    protected $fillable = [
        'facebook',
        'instagram',
        'twitter',
        'youtube',
        'linkedin',
        'pinterest',
        'whatsapp',
    ];
}