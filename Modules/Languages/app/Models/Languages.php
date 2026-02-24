<?php

namespace Modules\Languages\Models;

use Illuminate\Database\Eloquent\Model;

class Languages extends Model
{
    protected $table = 'languages';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'resume_id',
        'name',
        'level'
    ];

    public $timestamps = true;
}
