<?php

namespace App\Filament\Resources\CityCategories;

use App\Filament\Resources\CityCategories\Pages\CreateCityCategory;
use App\Filament\Resources\CityCategories\Pages\EditCityCategory;
use App\Filament\Resources\CityCategories\Pages\ListCityCategories;
use App\Filament\Resources\CityCategories\Schemas\CityCategoryForm;
use App\Filament\Resources\CityCategories\Tables\CityCategoriesTable;
use App\Models\CityCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CityCategoryResource extends Resource
{
    protected static ?string $model = CityCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CityCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CityCategoriesTable::configure($table);

        
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCityCategories::route('/'),
            'create' => CreateCityCategory::route('/create'),
            'edit' => EditCityCategory::route('/{record}/edit'),
        ];
    }
}
