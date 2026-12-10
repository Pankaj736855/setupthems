<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Companysettings extends Model
{
    protected $fillable = [
        'mobiles',
        'whatsapp_nb',
        'emails',

        'address_1',
        'address_1_iframe',
        'address_1_map_link',
        'address_1_time',

        'address_2',
        'address_2_iframe',
        'address_2_map_link',
        'address_2_time',

        'address_3',
        'address_3_iframe',
        'address_3_map_link',
        'address_3_time',

        'display_img',
        'display_img_alt',

        'bc_img',
        'bc_img_alt'
    ];
}