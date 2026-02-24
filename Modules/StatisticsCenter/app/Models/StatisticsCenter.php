<?php

namespace Modules\StatisticsCenter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\StatisticsCenter\Database\Factories\StatisticsCenterFactory;

class StatisticsCenter extends Model
{
    use HasFactory;

    protected $table = 'statistics';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'visitor',
        'target_type',
        'target_id',
    ];

    public $timestamps = true;

    protected static function newFactory(): StatisticsCenterFactory
    {
        //return StatisticsCenterFactory::new();
    }
}
