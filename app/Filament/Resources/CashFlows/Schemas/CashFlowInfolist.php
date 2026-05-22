<?php

namespace App\Filament\Resources\CashFlows\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CashFlowInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'entrada' => 'Entrada',
                        'saida' => 'Saída',
                        default => $state,
                    }),

                TextEntry::make('description')
                    ->label('Descrição'),

                TextEntry::make('amount')
                    ->label('Valor')
                    ->money('BRL'),

                TextEntry::make('movement_date')
                    ->label('Data Movimento')
                    ->date('d/m/Y'),

                TextEntry::make('category')
                    ->label('Categoria')
                    ->placeholder('-'),

                TextEntry::make('payment_method')
                    ->label('Forma de Pagamento')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pix' => 'PIX',
                        'dinheiro' => 'Dinheiro',
                        'cartao' => 'Cartão',
                        'boleto' => 'Boleto',
                        'transferencia' => 'Transferência',
                        default => $state,
                    })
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