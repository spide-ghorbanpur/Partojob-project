<?php

namespace Modules\Resume\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Advertisements\Models\Advertisements;
use Modules\City\Models\City;
use Modules\FileManager\Models\FileManager;
use Modules\JobGroup\Models\JobGroup;
use Modules\JobHistory\Models\JobHistory;
use Modules\Languages\Models\Languages;
use Modules\Salary\Models\Salary;

class Resume extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'resume';

    protected $fillable = [
        "user_id",
        "job_title",
        "job_status",
        "avatar",
        "gender",
        "marital_status",
        "military_status",
        "city_id",
        "neighborhood",
        "birth_year",
        "salary_id",
        "biography",
        "disability",
        "plan",
        "salaryprice",
    ];

    public $timestamps = true;

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function userPublic()
    {
        return $this->hasOne(User::class, 'id', 'user_id')->select('id', 'first_name', 'last_name');
    }

    public function city_tbl()
    {
        return $this->hasOne(City::class, 'id', 'city_id');
    }

    public function salary_tbl()
    {
        return $this->hasOne(Salary::class, 'id', 'salary_id');
    }

    public function job_group_tbl()
    {
        return $this->belongsToMany(JobGroup::class);
    }

    public function job_history_tbl()
    {
        return $this->hasMany(JobHistory::class);
    }

    public function education_history_tbl()
    {
        return $this->hasMany(ResumeEducation::class);
    }

    public function language_history_tbl()
    {
        return $this->hasMany(Languages::class);
    }

    public function avatar_tbl()
    {
        return $this->hasOne(FileManager::class, 'id', 'avatar')->select('file_name', 'used', 'file_type', 'sizes');
    }

    public function avatars_tbl()
    {
        return $this->belongsTo(FileManager::class, 'avatar'); // avatar_id: فیلد کلید خارجی در جدول resumes
    }

    public function advertisements()
    {
        return $this->belongsToMany(Advertisements::class, 'advertisements_resume')->withTimestamps();
    }
}
