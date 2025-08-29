<?php

namespace App\Filament\Resources\CityCategories\Pages;

use App\Filament\Resources\CityCategories\CityCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCityCategory extends EditRecord
{
    protected static string $resource = CityCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
