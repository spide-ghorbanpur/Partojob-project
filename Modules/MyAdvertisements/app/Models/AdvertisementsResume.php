<?php

namespace Modules\MyAdvertisements\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Resume\Models\Resume;

class AdvertisementsResume extends Model
{
    protected $table = 'advertisements_resume';
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'advertisements_id',
        'resume_id',
        'status',
        'viewed'
    ];

    public $timestamps = true;

    public function resume(){
        return $this->hasOne(Resume::class, 'id', 'resume_id');
    }
}
