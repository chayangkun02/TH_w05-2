<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $table = "building";
    protected $fillable = ['code','name_th','name_en','description','image_path','latitude','longitude'];
}