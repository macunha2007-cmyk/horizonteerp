<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')
                    ->label('Venda')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('customer.name')
                    ->label('Cliente')
                    ->searchable()
                    ->placeholder('Cliente não informado'),

                BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'aberta' => 'Aberta',
                        'finalizada' => 'Finalizada',
                        'cancelada' => 'Cancelada',
                        default => $state,
                    })
                    ->colors([
                        'warning' => 'aberta',
                        'success' => 'finalizada',
                        'danger' => 'cancelada',
                    ]),

                TextColumn::make('payment_method')
                    ->label('Pagamento')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pix' => 'PIX',
                        'dinheiro' => 'Dinheiro',
                        'cartao' => 'Cartão',
                        'boleto' => 'Boleto',
                        'transferencia' => 'Transferência',
                        default => '-',
                    }),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                Action::make('receipt')
                    ->label('Comprovante')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record) => route('sales.receipt', $record))
                    ->openUrlInNewTab(),

                ViewAction::make()
                    ->label('Visualizar'),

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