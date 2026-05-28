<?php

namespace App\Filament\Resources\Modules\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Módulo do Sistema')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->helperText('Exemplo: financeiro, estoque, pdv'),

                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->default(true),

                        Textarea::make('description')
                            ->label('Descrição')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }
}