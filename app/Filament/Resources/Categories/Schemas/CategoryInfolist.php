<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\ColorEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Categoria')
                    ->schema([

                        TextEntry::make('name')
                            ->label('Nome'),

                        TextEntry::make('type')
                            ->label('Tipo')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                'produto' => 'Produto',
                                'servico' => 'Serviço',
                                default => $state,
                            }),

                        ColorEntry::make('color')
                            ->label('Cor'),

                        TextEntry::make('icon')
                            ->label('Ícone'),

                        IconEntry::make('is_active')
                            ->label('Ativo')
                            ->boolean(),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),

                    ])
                    ->columns(2),
            ]);
    }
}