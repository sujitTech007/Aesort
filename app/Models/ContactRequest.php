<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    protected $fillable = [
        'form_type',
        'name',
        'email',
        'phone',
        'company',
        'subject',
        'industry',
        'interest',
        'role',
        'building_portfolio',
        'number_of_sites',
        'region',
        'message',
    ];
}
