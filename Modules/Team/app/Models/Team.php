<?php

namespace Modules\Team\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\City\Models\City;
use Modules\Company\Models\Company;
use Modules\ContractType\Models\ContractType;
use Modules\Education\Models\Education;
use Modules\JobGroup\Models\JobGroup;
use Modules\Military\Models\Military;
use Modules\Resume\Models\Resume;
use Modules\Salary\Models\Salary;
use Modules\WorkExperience\Models\WorkExperience;

class Team extends Model
{
    use Sluggable;
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'team';
    protected $fillable = [
        'user_id',
        'company_id',
        'title',
        'slug',
        'image',
        'level',
        'description',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['slug']
            ]
        ];
    }
    public $timestamps = true;

    public function job_group() {
        return $this->hasOne(JobGroup::class, 'id', 'job_group_id');
    }

    public function jobGroups()
    {
        return $this->belongsToMany(JobGroup::class);
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

    public function companies(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function city() {
        return $this->hasOne(City::class, 'id', 'city_id');
    }
    public function contract() {
        return $this->hasOne(ContractType::class, 'id', 'contract_type_id');
    }
    public function salary() {
        return $this->hasOne(Salary::class, 'id', 'salary_id');
    }
    public function work_experience() {
        return $this->hasOne(WorkExperience::class, 'id', 'work_experience_id');
    }
    public function military() {
        return $this->hasOne(Military::class, 'id', 'military_id');
    }
    public function education() {
        return $this->hasOne(Education::class, 'id', 'education_id');
    }

    public function resumes()
    {
        return $this->belongsToMany(Resume::class, 'team_resume')->withPivot(['status', 'created_at', 'updated_at'])->withTimestamps();
    }
}
