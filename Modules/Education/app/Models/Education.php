<?php

namespace Modules\Education\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'education';
    protected $fillable = [
        'title',
        'slug'
    ];
}
