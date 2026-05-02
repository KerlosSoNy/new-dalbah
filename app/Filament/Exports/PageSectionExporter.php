<?php

namespace App\Filament\Exports;

use App\Models\PageSection;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class PageSectionExporter extends Exporter
{
    protected static ?string $model = PageSection::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),

            ExportColumn::make('page.title')
                ->label('Page Title'),

            ExportColumn::make('page.key')
                ->label('Page Key'),

            ExportColumn::make('title')
                ->label('Section Title'),

            ExportColumn::make('key')
                ->label('Section Key'),

            ExportColumn::make('order')
                ->label('Order'),

            ExportColumn::make('is_active')
                ->label('Active Status')
                ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive'),

            ExportColumn::make('blocks_count')
                ->label('Blocks Count')
                ->counts('blocks'),
        ];
    }

    public function getFileName(Export $export): string
    {
        return 'page-sections-' . date('Y-m-d-H-i-s');
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your page sections export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
