<?php

namespace App\Filament\Resources\CityCategories\Pages;

use App\Filament\Resources\CityCategories\CityCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCityCategory extends CreateRecord
{
    protected static string $resource = CityCategoryResource::class;
}
