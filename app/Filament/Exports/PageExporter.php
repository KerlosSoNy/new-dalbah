<?php

namespace App\Filament\Exports;

use App\Models\Page;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class PageExporter extends Exporter
{
    protected static ?string $model = Page::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),

            ExportColumn::make('title')
                ->label('Page Title'),

            ExportColumn::make('key')
                ->label('Page Key'),

            ExportColumn::make('order')
                ->label('Display Order'),

            ExportColumn::make('sections_count')
                ->label('Sections Count')
                ->counts('sections'),

            ExportColumn::make('contents_count')
                ->label('Contents Count')
                ->counts('contents'),
        ];
    }

    public function getFileName(Export $export): string
    {
        return 'pages-complete-' . date('Y-m-d-H-i-s');
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your pages export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    /**
     * Custom method to get additional export options
     */
    public static function getOptionsFormComponents(): array
    {
        return [
            // You can add custom export options here if needed
        ];
    }

    /**
     * Custom method to modify the query for export
     */
    public static function modifyQuery(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->with(['sections', 'contents']);
    }
}
