<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Movimentação')
                    ->schema([

                        Select::make('product_id')
                            ->label('Produto')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'entrada' => 'Entrada',
                                'saida' => 'Saída',
                                'ajuste' => 'Ajuste',
                            ])
                            ->required(),

                        TextInput::make('quantity')
                            ->label('Quantidade')
                            ->numeric()
                            ->required(),

                        TextInput::make('unit_cost')
                            ->label('Custo Unitário')
                            ->numeric()
                            ->prefix('R$')
                            ->default(0),

                        TextInput::make('source')
                            ->label('Origem'),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }
}