<?php

namespace App\Filament\Resources\NewsSliderContents\Pages;

use App\Filament\Resources\NewsSliderContents\NewsSliderContentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsSliderContent extends EditRecord
{
    protected static string $resource = NewsSliderContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
