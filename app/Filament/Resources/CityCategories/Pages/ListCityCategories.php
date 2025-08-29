<?php

namespace App\Filament\Resources\CityCategories\Pages;

use App\Filament\Resources\CityCategories\CityCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCityCategories extends ListRecords
{
    protected static string $resource = CityCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
