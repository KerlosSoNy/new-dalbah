<?php

namespace App\Console\Commands;

use App\Jobs\BlockContentTransformationJob;
use App\Models\BlockContent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessBlockContentTransformations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'block-contents:process-transformations {--force : Force processing even if no null transformed_details found}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process all block contents with null transformed_details using BlockContentTransformationJob';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to process block contents with null transformed_details...');

        // Find block contents with null transformed_details
        $blockContents = BlockContent::query()
            ->whereNull('transformed_details')
            ->get();

        if ($blockContents->isEmpty()) {
            $this->info('No block contents with null transformed_details found.');

            if ($this->option('force')) {
                $this->info('Force option enabled. Processing all block contents...');
                $blockContents = BlockContent::all();
            } else {
                $this->info('Use --force option to process all block contents regardless of transformed_details status.');
                return 0;
            }
        }

        $this->info("Found {$blockContents->count()} block contents to process.");

        $processedCount = 0;
        $failedCount = 0;

        $progressBar = $this->output->createProgressBar($blockContents->count());
        $progressBar->start();

        foreach ($blockContents as $blockContent) {
            try {
                // Dispatch the transformation job
                BlockContentTransformationJob::dispatch($blockContent);

                $processedCount++;

                // Log the processing
                Log::info("Block content transformation job dispatched", [
                    'block_content_id' => $blockContent->id,
                    'page_id' => $blockContent->page_id,
                    'section_id' => $blockContent->section_id,
                    'block_id' => $blockContent->block_id,
                    'language_id' => $blockContent->language_id,
                    'dispatched_at' => now()->toDateTimeString(),
                ]);
            } catch (\Exception $e) {
                $failedCount++;

                $this->error("✗ Failed to dispatch job for block content ID: {$blockContent->id}");
                $this->error("Error: " . $e->getMessage());

                Log::error("Failed to dispatch BlockContentTransformationJob", [
                    'block_content_id' => $blockContent->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        $this->info("Processing completed!");
        $this->info("✓ Successfully processed: {$processedCount} block contents");

        if ($failedCount > 0) {
            $this->warn("⚠ Failed to process: {$failedCount} block contents");
        }

        $this->info("All transformation jobs have been dispatched to the queue.");
        $this->info("Check your queue worker to ensure jobs are being processed.");

        return 0;
    }
}
