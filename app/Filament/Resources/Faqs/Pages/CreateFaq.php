<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateFaq extends CreateRecord
{
    protected static string $resource = FaqResource::class;
}
