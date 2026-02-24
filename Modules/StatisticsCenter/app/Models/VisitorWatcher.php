<?php

namespace Modules\StatisticsCenter\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\StatisticsCenter\Database\Factories\VisitorWatcherFactory;

class VisitorWatcher extends Model
{
    use HasFactory;

    protected $table = 'visitor_watcher';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'ip',
        'target_type',
        'target_id',
        'type'
    ];

    public $timestamps = true;

    protected static function newFactory(): VisitorWatcherFactory
    {
        //return VisitorWatcherFactory::new();
    }
}
