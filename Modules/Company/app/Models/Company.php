<?php

namespace Modules\Company\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Advertisements\Models\Advertisements;
use Modules\FileManager\Models\FileManager;

class Company extends Model
{
    use Sluggable;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'company';
    protected $fillable = [
        'name',
        'subtitle',
        'slug',
        'avatar',
        'cover',
        'user_id',
        'biography',
        'culture',
        'website',
        'address',
        'personnel',
        'sections',
        'facilities',
        'phone'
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

    public function can_add_ads()
    {
        if(empty($this->name) || empty($this->address) || empty($this->phone) ||empty($this->sections)   )
        {
            return false;
        }
            return true;
  }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function advertisements(): HasMany
    {
        return $this->hasMany(Advertisements::class, 'company_id');
    }

    public function avatars_tbl()
    {
        return $this->belongsTo(FileManager::class, 'avatar'); // avatar_id: فیلد کلید خارجی در جدول resumes
    }

    public function cover_tbl()
    {
        return $this->belongsTo(FileManager::class, 'cover'); // avatar_id: فیلد کلید خارجی در جدول resumes
    }
}
