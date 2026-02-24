<?php

namespace Modules\AppSetting\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\AppSetting\Database\Factories\AppSettingFactory;

class AppSetting extends Model
{

    protected $table = 'app_setting';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'meta_key',
        'meta_value',
    ];

    public $timestamps = false;
}
