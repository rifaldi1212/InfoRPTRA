<?php

namespace App\Filament\Resources\CityCategories\Schemas;

use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class CityCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('city')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function (callable $set, ?string $state) {
                    $set('slug', \Illuminate\Support\Str::slug($state));
    }),

                TextInput::make('slug')
                ->readOnly(),

            ]);
    }
}
