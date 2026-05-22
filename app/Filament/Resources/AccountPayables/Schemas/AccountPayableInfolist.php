<?php

namespace App\Filament\Resources\AccountPayables\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AccountPayableInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('supplier_name')->label('Fornecedor')->placeholder('-'),
                TextEntry::make('description')->label('Descrição'),
                TextEntry::make('amount')->label('Valor')->money('BRL'),
                TextEntry::make('due_date')->label('Vencimento')->date('d/m/Y'),
                TextEntry::make('payment_date')->label('Data Pagamento')->date('d/m/Y')->placeholder('-'),

                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pendente' => 'Pendente',
                        'pago' => 'Pago',
                        'vencido' => 'Vencido',
                        'cancelado' => 'Cancelado',
                        default => $state,
                    }),

                TextEntry::make('payment_method')
                    ->label('Forma de Pagamento')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pix' => 'PIX',
                        'dinheiro' => 'Dinheiro',
                        'cartao' => 'Cartão',
                        'boleto' => 'Boleto',
                        'transferencia' => 'Transferência',
                        default => $state,
                    })
                    ->placeholder('-'),

                TextEntry::make('notes')->label('Observações')->placeholder('-')->columnSpanFull(),
                TextEntry::make('created_at')->label('Criado em')->dateTime('d/m/Y H:i'),
            ]);
    }
}