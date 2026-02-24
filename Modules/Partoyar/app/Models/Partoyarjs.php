<?php

namespace Modules\Partoyar\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\JobGroup\Models\JobGroup;
use Modules\Resume\Models\Resume;

class Partoyarjs extends Model
{
    use Sluggable;
    protected $table = 'partoyar_js';
    /**
     * The attributes that are mass assignable.
     */
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault(['first_name'=>'','last_name' => '']);
    }
    public function job_group() {
        return $this->belongsTo(JobGroup::class, 'id', 'job_group_id');
    }

    protected $guarded = [];

    public $timestamps = true;

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

}
