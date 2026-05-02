<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewArticle extends ViewRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->label(__('articles.table.actions.edit'))
                ->icon('heroicon-o-pencil')
                ->color('primary')
                ->url(fn($record) => route('filament.admin.resources.articles.edit', $record))
                ->openUrlInNewTab(),
            Action::make('view')
                ->label(__('articles.table.actions.view_on_website'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('success')
                ->url(fn($record) => route('articles.show.one', $record->slug))
                ->openUrlInNewTab()
                ->visible(fn($record) => $record->is_active),
        ];
    }
}
