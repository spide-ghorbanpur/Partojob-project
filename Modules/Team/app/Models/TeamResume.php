<?php

namespace Modules\Team\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Team\Database\Factories\TeamResumeFactory;

class TeamResume extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'team_resume';
    protected $fillable = [];

    public $timestamps = true;

}
