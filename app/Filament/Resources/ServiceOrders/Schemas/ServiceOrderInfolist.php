<?php

namespace App\Filament\Resources\ServiceOrders\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceOrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Ordem de Serviço')
                    ->schema([

                        TextEntry::make('customer.name')
                            ->label('Cliente')
                            ->placeholder('-'),

                        TextEntry::make('number')
                            ->label('Número')
                            ->placeholder('-'),

                        TextEntry::make('title')
                            ->label('Título'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn ($state) => match ($state) {
                                'aberta' => 'Aberta',
                                'em_andamento' => 'Em andamento',
                                'finalizada' => 'Finalizada',
                                'cancelada' => 'Cancelada',
                                default => $state,
                            }),

                        TextEntry::make('opened_at')
                            ->label('Data Abertura')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        TextEntry::make('closed_at')
                            ->label('Data Fechamento')
                            ->date('d/m/Y')
                            ->placeholder('-'),

                        TextEntry::make('total_amount')
                            ->label('Valor Total')
                            ->money('BRL'),

                        TextEntry::make('description')
                            ->label('Descrição')
                            ->placeholder('-')
                            ->columnSpanFull(),

                        TextEntry::make('notes')
                            ->label('Observações')
                            ->placeholder('-')
                            ->columnSpanFull(),

                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Itens da Ordem')
                    ->schema([

                        RepeatableEntry::make('items')
                            ->label('Itens')
                            ->schema([

                                TextEntry::make('product.name')
                                    ->label('Produto/Serviço')
                                    ->placeholder('-'),

                                TextEntry::make('description')
                                    ->label('Descrição'),

                                TextEntry::make('quantity')
                                    ->label('Qtd'),

                                TextEntry::make('unit_price')
                                    ->label('Valor Unitário')
                                    ->money('BRL'),

                                TextEntry::make('total_price')
                                    ->label('Total')
                                    ->money('BRL'),

                            ])
                            ->columns(5)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),

            ]);
    }
}