<?php

namespace App\Jobs;

use App\Models\Content;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ContentGenerationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Content $content)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        try {
            $this->content->refresh();
            $details = $this->content->details;

            // Validate details structure
            if (!$this->validateDetailsStructure($details)) {
                throw new Exception('Invalid details structure for content ID: ' . $this->content->id);
            }

            $updatedDetails = $this->processDetails($details);
            // Only update if there are actual changes
            if ($updatedDetails !== $details) {
                $this->content->update(['transformed_details' => $updatedDetails]);

                Log::info('Content generation completed successfully', [
                    'content_id' => $this->content->id,
                    'items_processed' => count($updatedDetails)
                ]);
            } else {
                Log::info('No changes needed for content', [
                    'content_id' => $this->content->id
                ]);
            }
        } catch (Exception $e) {
            //throw $th;
            Log::error('Content generation failed', [
                'content_id' => $this->content->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-throw to trigger retry mechanism
            throw $e;
        }
    }

    /**
     * Validate the structure of details array
     */
    private function validateDetailsStructure(mixed $details): bool
    {
        if (!is_array($details)) {
            return false;
        }

        foreach ($details as $item) {
            if (!is_array($item) || !isset($item['title'])) {
                return false;
            }
        }

        return true;
    }

    private function processDetails($details): array
    {
        $processedDetails = [];

        foreach ($details as $item) {
            // Skip items without title
            if (empty($item['title']) || !is_string($item['title']) || !is_bool($item['is_active']) || !$item['is_active']) {
                continue;
            }

            // Generate unique slug
            $slug = Str::slug($item['title']);
            $item['slug'] = $slug;

            $processedDetails[] = $item;
        }

        return $processedDetails;
    }
}
