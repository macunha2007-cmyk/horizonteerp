<?php

namespace App\Filament\Resources\CashFlows\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CashFlowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Fluxo de Caixa')
                    ->schema([

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'entrada' => 'Entrada',
                                'saida' => 'Saída',
                            ])
                            ->required(),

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

                        DatePicker::make('movement_date')
                            ->label('Data Movimento')
                            ->required(),

                        TextInput::make('category')
                            ->label('Categoria'),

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