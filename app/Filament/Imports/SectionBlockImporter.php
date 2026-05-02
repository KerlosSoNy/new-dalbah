<?php

namespace App\Filament\Imports;

use App\Models\PageSection;
use App\Models\SectionBlock;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Number;

class SectionBlockImporter extends Importer
{
    protected static ?string $model = SectionBlock::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('section_key')
                ->requiredMapping()
                ->relationship('section', resolveUsing: 'key')
                ->label('Section Key')
                ->rules(['required', 'exists:page_sections,key']),

            ImportColumn::make('title')
                ->requiredMapping()
                ->label('Block Title')
                ->rules(['required', 'max:255']),

            ImportColumn::make('key')
                ->requiredMapping()
                ->label('Block Key')
                ->rules(['required', 'max:255']),

            ImportColumn::make('position')
                ->requiredMapping()
                ->label('Position')
                ->rules(['required', 'integer', 'min:1']),

            ImportColumn::make('contents')
                ->requiredMapping()
                ->label('Content JSON')
                ->rules(['required', 'json']),
        ];
    }

    public function resolveRecord(): SectionBlock
    {
        $section = PageSection::where('key', $this->data['section_key'])->first();
        return SectionBlock::firstOrNew([
            'key' => $this->data['key'],
            'section_id' => $section->id,
        ]);
    }

    protected function beforeCreate(): void
    {
        $section = PageSection::where('key', $this->data['section_key'])->first();
        if (!$section) {
            throw new \Exception("Section with key '{$this->data['section_key']}' not found.");
        }

        $this->data['section_id'] = $section->id;
        $this->data['is_active'] = true;
    }

    protected function afterCreate(): void
    {
        $this->record->contents = [json_decode($this->record->contents, true)];
        $this->record->save();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your section blocks import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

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
