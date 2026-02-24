<?php

namespace Modules\MyTeams\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class TeamsResume extends Model
{
    protected $table = 'teams_resume';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'teams_id',
        'resume_id',
        'status',
        'viewed'
    ];

    public $timestamps = true;

    public function resume(){
        return $this->hasOne(Resume::class, 'id', 'resume_id');
    }
}
