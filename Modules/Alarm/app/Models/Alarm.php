<?php

namespace Modules\Alarm\Models;

use Illuminate\Database\Eloquent\Model;

class Alarm extends Model
{

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'alarm';
    protected $fillable = ['body','user_id'];
}
