<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

abstract class BaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = [60, 300, 600]; // 1m, 5m, 10m

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        Log::critical("Job Failure: " . get_class($this), [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
            'payload' => $this->getJobData(),
        ]);

        // Option: Send notification to Slack/Discord here
    }

    /**
     * Get the data payload for logging purposes.
     */
    protected function getJobData(): array
    {
        return [];
    }
}
