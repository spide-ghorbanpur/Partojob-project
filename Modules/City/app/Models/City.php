<?php

namespace Modules\City\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name', 'province'];

    public $timestamps = false;
}
