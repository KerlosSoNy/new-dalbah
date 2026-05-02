<?php

namespace App\Console\Commands;

use App\Models\JobAnnouncement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateExpiredJobAnnouncements extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:update-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update expired job announcements status to expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to check for expired job announcements...');

        // Get current date and time
        $now = now();
        
        // Find job announcements that are expired
        $expiredJobs = JobAnnouncement::query()
            ->where('status', '!=', 'expired')
            ->where('is_published', true)
            ->where(function ($query) use ($now) {
                $query->where('end_date', '<', $now->toDateString())
                    ->orWhere(function ($subQuery) use ($now) {
                        $subQuery->where('end_date', '=', $now->toDateString())
                            ->where('end_time', '<', $now->format('H:i:s'));
                    });
            })
            ->get();

        if ($expiredJobs->isEmpty()) {
            $this->info('No expired job announcements found.');
            return 0;
        }

        $this->info("Found {$expiredJobs->count()} expired job announcements.");

        $updatedCount = 0;
        foreach ($expiredJobs as $job) {
            try {
                $job->update([
                    'status' => 'expired',
                    'is_published' => false
                ]);
                
                $updatedCount++;
                $this->line("✓ Updated job: {$job->code} - {$job->title_en}");
                
                // Log the update
                Log::info("Job announcement expired: {$job->code} - {$job->title_en}", [
                    'job_id' => $job->id,
                    'code' => $job->code,
                    'title' => $job->title_en,
                    'expired_at' => $now->toDateTimeString(),
                    'end_date' => $job->end_date,
                    'end_time' => $job->end_time
                ]);
                
            } catch (\Exception $e) {
                $this->error("✗ Failed to update job: {$job->code} - {$job->title_en}");
                $this->error("Error: " . $e->getMessage());
                
                Log::error("Failed to update expired job announcement: {$job->code}", [
                    'job_id' => $job->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        $this->info("Successfully updated {$updatedCount} job announcements to expired status.");
        
        return 0;
    }
}
