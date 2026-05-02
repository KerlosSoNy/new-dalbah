<?php

namespace App\Filament\Imports;

use App\Jobs\BlockContentTransformationJob;
use App\Models\BlockContent;
use App\Models\Language;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SectionBlock;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Number;

class BlockContentImporter extends Importer
{
    protected static ?string $model = BlockContent::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('page_key')
                ->requiredMapping()
                ->label('Page Key')
                ->rules(['required', 'exists:pages,key'])
                ->relationship('page', resolveUsing: 'key'),

            ImportColumn::make('section_key')
                ->relationship('section', resolveUsing: 'key')
                ->requiredMapping()
                ->label('Section Key')
                ->rules(['required', 'exists:page_sections,key']),

            ImportColumn::make('block_key')
                ->relationship('block', resolveUsing: 'key')
                ->requiredMapping()
                ->label('Block Key')
                ->rules(['required', 'exists:section_blocks,key']),

            ImportColumn::make('language_code')
                ->relationship('language', resolveUsing: 'code')
                ->requiredMapping()
                ->label('Language Code')
                ->rules(['required', 'exists:languages,code']),

            ImportColumn::make('position')
                ->requiredMapping()
                ->label('Position')
                ->rules(['required', 'integer', 'min:0']),

            ImportColumn::make('details')
                ->label('Details JSON')
                ->rules(['nullable', 'json']),
        ];
    }

    public function resolveRecord(): BlockContent
    {
        // Try to find existing record by unique combination
        $record = null;

        if (
            !empty($this->data['page_key']) && !empty($this->data['section_key']) &&
            !empty($this->data['block_key']) && !empty($this->data['language_code'])
        ) {

            $page = Page::where('key', $this->data['page_key'])->first();
            $section = PageSection::where('key', $this->data['section_key'])->first();
            $block = SectionBlock::where('key', $this->data['block_key'])->first();
            $language = Language::where('code', $this->data['language_code'])->first();

            if ($page && $section && $block && $language) {
                $record = BlockContent::where('page_id', $page->id)
                    ->where('section_id', $section->id)
                    ->where('block_id', $block->id)
                    ->where('language_id', $language->id)
                    ->first();
            }
        }

        return $record ?? new BlockContent();
    }

    protected function beforeCreate(): void
    {
        Log::info('Importing Block Content:', $this->data);

        // Get the page by key
        $page = Page::where('key', $this->data['page_key'])->first();
        if (!$page) {
            throw new \Exception("Page with key '{$this->data['page_key']}' not found.");
        }

        // Get the section by key
        $section = PageSection::where('key', $this->data['section_key'])->first();
        if (!$section) {
            throw new \Exception("Section with key '{$this->data['section_key']}' not found.");
        }

        // Get the block by key
        $block = SectionBlock::where('key', $this->data['block_key'])->first();
        if (!$block) {
            throw new \Exception("Block with key '{$this->data['block_key']}' not found.");
        }

        // Get the language by code
        $language = Language::where('code', $this->data['language_code'])->first();
        if (!$language) {
            throw new \Exception("Language with code '{$this->data['language_code']}' not found.");
        }

        $this->data['page_id'] = $page->id;
        $this->data['section_id'] = $section->id;
        $this->data['block_id'] = $block->id;
        $this->data['language_id'] = $language->id;

        // Clear transformed_details as it will be regenerated
        $this->data['transformed_details'] = null;

        Log::info('Processed Block Content data:', $this->data);
    }

    protected function afterCreate(): void
    {
        $this->record->details = [json_decode($this->record->details, true)];
        $this->record->active = true;
        $this->record->save();
        BlockContentTransformationJob::dispatch($this->record);
    }

    protected function beforeUpdate(): void
    {
        $this->beforeCreate();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your block contents import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }

    /**
     * Get the import options form components
     */
    public static function getOptionsFormComponents(): array
    {
        return [
            // You can add custom import options here if needed
        ];
    }
}
