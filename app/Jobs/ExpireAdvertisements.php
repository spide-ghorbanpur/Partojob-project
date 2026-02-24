<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Advertisements\Models\Advertisements;

class ExpireAdvertisements implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Advertisements::where('expire_at', '<=', now())
            ->where('status', '!=', 'expired')
            ->update(['status' => 'expired']);
    }
}
