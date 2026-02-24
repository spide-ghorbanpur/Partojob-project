<?php

namespace Modules\StatisticsCenter\app\Providers\Services;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Modules\FileManager\Http\Controllers\FileManagerController;
use Modules\StatisticsCenter\Models\StatisticsCenter;
use Modules\StatisticsCenter\Models\VisitorWatcher;

class StatisticsCenterResourceService
{
    public function visit($target_id, $target_type, $type = 'visit')
    {
        $VisitorWatcher = VisitorWatcher::where('ip', \Request::ip())->where('target_type', $target_type)->where('target_id', $target_id)->where('created_at', '>', now()->subDays(1)->endOfDay())->first();
        if ($VisitorWatcher === null) {
            /* Store Visitor */
            VisitorWatcher::create([
                'ip' => \Request::ip(),
                'target_type' => $target_type,
                'target_id' => $target_id,
                'type' => $type,
            ]);

            /* Sum to total visit */
            $Statistics = StatisticsCenter::updateOrCreate([
                'target_type' => $target_type,
                'target_id' => $target_id,
            ]);
            if (!$Statistics->wasRecentlyCreated) {
                $Statistics->update([
                    'visitor' => $Statistics->visitor + 1
                ]);
            }
        }
    }

    public function checkVisitor($target_id, $target_type, $type = 'visit', $dayAgo = 1)
    {
        $Visitor = VisitorWatcher::where('ip', \Request::ip())->where('target_type', $target_type)->where('target_id', $target_id)->where('type', 'rating')->where('created_at', '>', now()->subDays(1)->endOfDay())->count();
        if (!$Visitor) {
            VisitorWatcher::create([
                'ip' => \Request::ip(),
                'target_type' => $target_type,
                'target_id' => $target_id,
                'type' => $type,
            ]);
        }

        return $Visitor;

    }
}
