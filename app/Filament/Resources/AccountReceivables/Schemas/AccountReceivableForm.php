<?php

namespace App\Filament\Resources\AccountReceivables\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccountReceivableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Conta a Receber')
                    ->schema([

                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('description')
                            ->label('Descrição')
                            ->required(),

                        TextInput::make('total_amount')
    ->label('Valor Total')
    ->numeric()
    ->prefix('R$')
    ->step(0.01)
    ->minValue(0)
    ->default(0),

                        DatePicker::make('due_date')
                            ->label('Vencimento')
                            ->required(),

                        DatePicker::make('payment_date')
                            ->label('Data Pagamento'),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pendente' => 'Pendente',
                                'pago' => 'Pago',
                                'vencido' => 'Vencido',
                                'cancelado' => 'Cancelado',
                            ])
                            ->default('pendente')
                            ->required(),

                        Select::make('payment_method')
                            ->label('Forma de Pagamento')
                            ->options([
                                'pix' => 'PIX',
                                'dinheiro' => 'Dinheiro',
                                'cartao' => 'Cartão',
                                'boleto' => 'Boleto',
                                'transferencia' => 'Transferência',
                            ]),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }
}