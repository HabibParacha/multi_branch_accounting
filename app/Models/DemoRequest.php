<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'business_name',
        'ip_address',
        'user_agent',
    ];
}
