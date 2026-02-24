<?php

namespace Modules\Advertisements\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Advertisements\Database\Factories\AdvertisementsResumeFactory;

class AdvertisementsResume extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'advertisements_resume';
    protected $fillable = [];

    public $timestamps = true;

}
