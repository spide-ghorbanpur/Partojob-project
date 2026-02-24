<?php

namespace Modules\RatingSystem\Models;

use Illuminate\Database\Eloquent\Model;

class RatingSystem extends Model
{
    protected $table = 'rating_system';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'target_id',
        'target_type',
        'rate',
    ];

    public $timestamps = false;
}
