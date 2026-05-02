<?php

namespace App\Filament\Resources\NewsSliderContents\Pages;

use App\Filament\Resources\NewsSliderContents\NewsSliderContentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsSliderContents extends ListRecords
{
    protected static string $resource = NewsSliderContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
