<?php

namespace App\Filament\Resources\CashRegisters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CashRegistersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('user.name')
                    ->label('Operador')
                    ->searchable(),

                TextColumn::make('opened_at')
                    ->label('Abertura')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('closed_at')
                    ->label('Fechamento')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('opening_amount')
                    ->label('Saldo Inicial')
                    ->money('BRL'),

                TextColumn::make('sales_amount')
                    ->label('Vendas')
                    ->money('BRL'),

                TextColumn::make('expected_amount')
                    ->label('Esperado')
                    ->money('BRL'),

                TextColumn::make('counted_amount')
                    ->label('Conferido')
                    ->money('BRL'),

                TextColumn::make('difference_amount')
                    ->label('Diferença')
                    ->money('BRL'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'aberto' => 'Aberto',
                        'fechado' => 'Fechado',
                        default => $state,
                    }),

            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Excluir'),
                ]),
            ]);
    }
}