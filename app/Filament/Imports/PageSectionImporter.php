<?php

namespace App\Filament\Imports;

use App\Models\Page;
use App\Models\PageSection;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class PageSectionImporter extends Importer
{
    protected static ?string $model = PageSection::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('page_key')
                ->requiredMapping()
                ->relationship('page', resolveUsing: 'key')
                ->rules(['required', 'exists:pages,key']),

            ImportColumn::make('title')
                ->requiredMapping()
                ->label('Section Title')
                ->rules(['required', 'max:255']),

            ImportColumn::make('key')
                ->requiredMapping()
                ->label('Section Key')
                ->rules(['required', 'max:255']),

            ImportColumn::make('order')
                ->requiredMapping()
                ->label('Order')
                ->rules(['required', 'integer', 'min:0']),

        ];
    }

    public function resolveRecord(): PageSection
    {
        return PageSection::firstOrNew([
            'key' => $this->data['key'],
        ]);
    }

    protected function beforeCreate(): void
    {
        Log::info($this->data);
        $page = Page::where('key', $this->data['page_key'])->first();
        if (!isset($this->data['key'])) {
            $this->data['key'] = Str::slug($this->data['title']);
        }
        if (!isset($this->data['order'])) {
            $this->data['order'] = PageSection::where('page_id', $page->id)->max('order') + 1;
        }
        $this->data['page_id'] = $page->id;
        $this->data['is_active'] = true;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your page section import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
