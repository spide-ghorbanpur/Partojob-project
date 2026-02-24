<?php

namespace Modules\Military\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Military\Database\Factories\MilitaryFactory;

class Military extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'military';
    protected $fillable = [
        'title',
        'slug',
        'description'
    ];
}
