<?php

namespace App\Filament\Imports;

use App\Models\Page;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

class PageImporter extends Importer
{
    protected static ?string $model = Page::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('title')
                ->requiredMapping()
                ->rules(['required', 'max:255']),

            ImportColumn::make('order')
                ->requiredMapping()
                ->rules(['integer', 'min:0']),
        ];
    }

    public function resolveRecord(): Page
    {
        return Page::firstOrNew([
            'key' => Str::slug($this->data['title']),
        ]);
    }

    protected function beforeCreate(): void
    {
        $this->data['key'] = Str::slug($this->data['title']);
        $this->data['is_published'] = true;
        $this->data['published_at'] = now();
        if (!isset($this->data['order'])) {
            $this->data['order'] = Page::max('order') + 1;
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your page import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
