<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'service_duration',
        'service_price',
        'appointment_date',
        'appointment_time',
        'notes',
        'status',
    ];
}
