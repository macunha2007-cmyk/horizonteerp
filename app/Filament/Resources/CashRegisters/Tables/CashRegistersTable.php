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

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'aberto' => 'Aberto',
                        'fechado' => 'Fechado',
                        default => $state,
                    }),

                TextColumn::make('opened_at')
                    ->label('Abertura')
                    ->dateTime('d/m/Y H:i'),

                TextColumn::make('summary')
                    ->label('Resumo do Caixa')
                    ->html()
                    ->state(function ($record) {
                        return '
                            <strong>Inicial:</strong> R$ ' . number_format($record->opening_amount, 2, ',', '.') . '<br>
                            <strong>Vendas:</strong> R$ ' . number_format($record->sales_amount, 2, ',', '.') . '<br>
                            <strong>Esperado:</strong> R$ ' . number_format($record->expected_amount, 2, ',', '.');
                    }),

                TextColumn::make('difference_amount')
                    ->label('Diferença')
                    ->money('BRL'),

            ])
            ->recordActions([
                EditAction::make()
                    ->label('Abrir Caixa')
                    ->icon('heroicon-o-eye'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Excluir'),
                ]),
            ]);
    }
}