<?php

namespace App\Jobs;

use App\Models\BlockContent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BlockContentTransformationJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected BlockContent $record)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $this->transformBlockContent();
    }

    protected function transformBlockContent(): void
    {
        $details = [];
        foreach ($this->record->details as $detail) {
            if ($detail['type'] === 'single') {
                foreach ($detail['single_contents'] as $item) {
                    if (isset($item['text_value'])) {
                        $details[$detail['key']][$item['content_key']] = $item['text_value'];
                    } elseif (isset($item['file_value'])) {
                        Log::info($item['file_value']);
                        $details[$detail['key']][$item['content_key']] = Storage::url($item['file_value']);
                    } elseif (isset($item['rich_text_value'])) {
                        $details[$detail['key']][$item['content_key']] = $item['rich_text_value'];
                    }
                }
            } else if ($detail['type'] === 'multiple') {
                $details[$detail['key']] = [];
                foreach ($detail['multiple_contents'] as $item) {
                    $group = []; // Create a new object for each list
                    foreach ($item['list'] as $content) {
                        if (isset($content['text_value'])) {
                            $group[$content['content_key']] = $content['text_value'];
                        } elseif (isset($content['file_value'])) {
                            Log::info($content['file_value']);
                            $group[$content['content_key']] = Storage::url($content['file_value']);
                        } elseif (isset($content['rich_text_value'])) {
                            $group[$content['content_key']] = $content['rich_text_value'];
                        }
                    }
                    $details[$detail['key']][] = $group; // Append the group to the array
                }
            }
        }

        Log::info('Block Content Transformation Job completed successfully', [
            'block_content_id' => $this->record->id,
            'details' => $details
        ]);
        $this->record->transformed_details = $details;
        $this->record->save();
    }
}
