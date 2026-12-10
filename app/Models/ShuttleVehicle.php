<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShuttleVehicle extends Model
{
    protected $table = 'shuttle_vehicle';

    protected $fillable = [
        'code',
        'size',
        'active_status',
        'current_lat',
        'current_long',
    ];
}