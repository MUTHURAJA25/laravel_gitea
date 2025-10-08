<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'expected_date',
        'expected_time',
        'reference',
        'url',
        'message'
    ];
}
