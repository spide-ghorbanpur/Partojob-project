<?php

namespace Modules\Salary\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'salary';
    protected $fillable = ['title','slug'];
}
