<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallbackEnquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'message',
        'form_type',
    ];
}