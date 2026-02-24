<?php

namespace Modules\SectionGroup\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class SectionGroup extends Model
{
    use Sluggable;

    protected $table = 'section_group';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'section_group_name',
        'section_group_slug',
        'description'
    ];

    public function sluggable(): array
    {
        return [
            'section_group_slug' => [
                'source' => ['section_group_slug']
            ]
        ];
    }

    public $timestamps = false;

    public function resume()
    {
        return $this->belongsToMany(Resume::class);
    }
}
