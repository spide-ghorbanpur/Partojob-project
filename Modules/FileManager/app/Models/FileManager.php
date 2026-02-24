<?php

namespace Modules\FileManager\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\FileManager\Database\Factories\FileManagerFactory;

class FileManager extends Model
{
    protected $table = 'file_manager';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'uid',
        'disk',
        'org_name',
        'file_name',
        'extension',
        'file_type',
        'used',
        'sizes',
        'file_size'
    ];

    public $timestamps = true;
}
