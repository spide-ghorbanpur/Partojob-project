<?php

namespace Modules\Resume\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Education\Models\Education;

class ResumeEducation extends Model
{
    protected $table = 'resume_education';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'resume_id',
        'education_id',
        'field_if_study',
        'university_name',
        'to_date',
    ];

    public $timestamps = true;

    public function education_tbl()
    {
        return $this->hasOne(Education::class, 'id', 'education_id');
    }
}
