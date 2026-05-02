<?php

namespace App\Filament\Exports;

use App\Models\BlockContent;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class BlockContentExporter extends Exporter
{
    protected static ?string $model = BlockContent::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),

            ExportColumn::make('page.title')
                ->label('Page Title'),

            ExportColumn::make('page.key')
                ->label('Page Key'),

            ExportColumn::make('section.title')
                ->label('Section Title'),

            ExportColumn::make('section.key')
                ->label('Section Key'),

            ExportColumn::make('block.title')
                ->label('Block Title'),

            ExportColumn::make('block.key')
                ->label('Block Key'),

            ExportColumn::make('language.name')
                ->label('Language Name'),

            ExportColumn::make('language.code')
                ->label('Language Code'),

            ExportColumn::make('language.is_rtl')
                ->label('Language RTL')
                ->formatStateUsing(fn(bool $state): string => $state ? 'Yes' : 'No'),

            ExportColumn::make('position')
                ->label('Position'),

            ExportColumn::make('active')
                ->label('Active Status')
                ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive'),

            ExportColumn::make('details')
                ->label('Details JSON')
                ->formatStateUsing(function ($state) {
                    if (empty($state)) {
                        return 'No Details';
                    }

                    // Format JSON details in a readable way for export
                    return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                }),
        ];
    }

    public function getFileName(Export $export): string
    {
        return 'block-contents-with-details-' . date('Y-m-d-H-i-s');
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your block contents export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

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
        return $query->with(['page', 'section', 'block', 'language']);
    }
}
