<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emailsettings extends Model
{
    protected $fillable = [
        'to_mail',
        'password',
        'fromname',
        'cc_mail',
        'bcc_mail',
    ];
}