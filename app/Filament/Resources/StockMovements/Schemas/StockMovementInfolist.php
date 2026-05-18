<?php

namespace App\Filament\Resources\StockMovements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StockMovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('product.name')
                    ->label('Produto'),

                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'entrada' => 'Entrada',
                        'saida' => 'Saída',
                        'ajuste' => 'Ajuste',
                        default => $state,
                    }),

                TextEntry::make('quantity')
                    ->label('Quantidade'),

                TextEntry::make('unit_cost')
                    ->label('Custo Unitário')
                    ->money('BRL'),

                TextEntry::make('source')
                    ->label('Origem')
                    ->placeholder('-'),

                TextEntry::make('notes')
                    ->label('Observações')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),

            ]);
    }
}