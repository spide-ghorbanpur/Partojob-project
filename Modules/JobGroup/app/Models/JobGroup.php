<?php

namespace Modules\JobGroup\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class JobGroup extends Model
{
    use Sluggable;

    protected $table = 'job_group';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'job_group_name',
        'job_group_slug',
        'description'
    ];

    public function sluggable(): array
    {
        return [
            'job_group_slug' => [
                'source' => ['job_group_slug']
            ]
        ];
    }

    public $timestamps = false;

    public function resume()
    {
        return $this->belongsToMany(Resume::class);
    }
}
