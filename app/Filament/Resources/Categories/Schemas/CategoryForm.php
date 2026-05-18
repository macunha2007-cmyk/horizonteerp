<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Categoria')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'produto' => 'Produto',
                                'servico' => 'Serviço',
                            ])
                            ->required(),

                        ColorPicker::make('color')
    ->label('Cor')
    ->default('#ff9900'),

                        TextInput::make('icon')
                            ->label('Ícone')
                            ->default('heroicon-o-shopping-cart'),

                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->default(true),

                    ])
                    ->columns(2),
            ]);
    }
}