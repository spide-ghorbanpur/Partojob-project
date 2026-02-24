<?php

namespace Modules\WorkExperience\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// use Modules\WorkExperience\Database\Factories\WorkExperienceFactory;

class WorkExperience extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'work_experience';
    protected $fillable = [
        'title',
        'slug',
        'description'
    ];
}
