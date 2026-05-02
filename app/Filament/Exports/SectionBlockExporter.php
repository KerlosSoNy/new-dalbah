<?php

namespace App\Filament\Exports;

use App\Models\SectionBlock;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class SectionBlockExporter extends Exporter
{
    protected static ?string $model = SectionBlock::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),

            ExportColumn::make('section.title')
                ->label('Section Title'),

            ExportColumn::make('section.key')
                ->label('Section Key'),

            ExportColumn::make('title')
                ->label('Block Title'),

            ExportColumn::make('key')
                ->label('Block Key'),

            ExportColumn::make('position')
                ->label('Position'),

            ExportColumn::make('is_active')
                ->label('Active Status')
                ->formatStateUsing(fn(bool $state): string => $state ? 'Active' : 'Inactive'),

            ExportColumn::make('contents')
                ->label('Content JSON')
                ->formatStateUsing(function ($state) {
                    if (empty($state)) {
                        return 'No Content';
                    }

                    // Ensure state is an array for proper export
                    // if (!is_array($state)) {
                    //     $state = [$state];
                    // }

                    // Format JSON content in a readable way for export
                    return json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                }),

            ExportColumn::make('contents_summary')
                ->label('Content Summary')
                ->formatStateUsing(function ($state) {
                    if (empty($state)) {
                        return 'No Content';
                    }

                    // Create a human-readable summary of the content
                    $summary = [];
                    foreach ($state as $index => $content) {
                        if (isset($content['contents'])) {
                            $contentItems = [];
                            foreach ($content['contents'] as $item) {
                                $type = $item['type'] ?? 'unknown';
                                $key = $item['data']['key'] ?? 'unknown';
                                $contentItems[] = "{$type}:{$key}";
                            }
                            $summary[] = "Content " . ($index + 1) . ": " . implode(', ', $contentItems);
                        }
                    }

                    return implode('; ', $summary);
                }),

            // ExportColumn::make('contents_count')
            //     ->label('Content Items Count')
            //     ->formatStateUsing(function ($state) {
            //         if (empty($state)) {
            //             return '0';
            //         }

            //         $count = 0;
            //         foreach ($state as $content) {
            //             if (isset($content['contents'])) {
            //                 $count += count($content['contents']);
            //             }
            //         }

            //         return (string) $count;
            //     }),

            ExportColumn::make('block_contents_count')
                ->label('Block Contents Count')
                ->counts('contents'),
        ];
    }

    public function getFileName(Export $export): string
    {
        return 'section-blocks-with-content-' . date('Y-m-d-H-i-s');
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your section blocks export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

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
        return $query->with(['section', 'contents']);
    }
}
