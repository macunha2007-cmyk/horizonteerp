<?php

namespace App\Filament\Resources\CashRegisters\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class CashRegisterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Hidden::make('company_id')
                    ->default(fn () => Filament::auth()->user()?->company_id),

                Hidden::make('user_id')
                    ->default(fn () => Filament::auth()->id()),

                Section::make('Resumo do Caixa')
                    ->schema([
                        Placeholder::make('cash_summary')
                            ->label('')
                            ->content(function ($record) {
                                if (! $record) {
                                    return new HtmlString('<strong>Informe o saldo inicial para abrir o caixa.</strong>');
                                }

                                $opening = number_format((float) $record->opening_amount, 2, ',', '.');
                                $sales = number_format((float) $record->sales_amount, 2, ',', '.');
                                $supply = number_format((float) $record->supply_amount, 2, ',', '.');
                                $withdraw = number_format((float) $record->withdraw_amount, 2, ',', '.');
                                $expected = number_format((float) $record->expected_amount, 2, ',', '.');
                                $counted = number_format((float) $record->counted_amount, 2, ',', '.');
                                $difference = number_format((float) $record->difference_amount, 2, ',', '.');

                                return new HtmlString("
                                    <div style='font-size:15px; line-height:2'>
                                        <strong>Saldo Inicial:</strong> R$ {$opening}<br>
                                        <strong>Vendas:</strong> R$ {$sales}<br>
                                        <strong>Suprimentos:</strong> R$ {$supply}<br>
                                        <strong>Sangrias:</strong> R$ {$withdraw}<br>
                                        <hr>
                                        <strong style='font-size:20px'>Valor Esperado: R$ {$expected}</strong><br>
                                        <strong>Valor Conferido:</strong> R$ {$counted}<br>
                                        <strong>Diferença:</strong> R$ {$difference}
                                    </div>
                                ");
                            })
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Fechamento do Caixa')
                    ->schema([

                        Placeholder::make('expected_value')
                            ->label('Valor Esperado')
                            ->content(fn ($record) => 'R$ ' . number_format((float) ($record?->expected_amount ?? 0), 2, ',', '.')),

                        TextInput::make('counted_amount')
                            ->label('Valor Conferido')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $expected = (float) ($get('expected_amount') ?: 0);
                                $counted = (float) ($state ?: 0);

                                $set('difference_amount', $counted - $expected);
                            }),

                        TextInput::make('difference_amount')
                            ->label('Diferença')
                            ->prefix('R$')
                            ->numeric()
                            ->readOnly()
                            ->default(0),

                        DateTimePicker::make('closed_at')
                            ->label('Fechado em')
                            ->readOnly(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Observação do Fechamento')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Observações')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Abertura')
                    ->schema([

                        DateTimePicker::make('opened_at')
                            ->label('Aberto em')
                            ->default(now())
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aberto' => 'Aberto',
                                'fechado' => 'Fechado',
                            ])
                            ->default('aberto')
                            ->required(),

                        TextInput::make('opening_amount')
                            ->label('Saldo Inicial')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0)
                            ->required(),

                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Movimentações')
                    ->schema([

                        TextInput::make('sales_amount')
                            ->label('Vendas')
                            ->prefix('R$')
                            ->numeric()
                            ->readOnly()
                            ->default(0),

                        TextInput::make('supply_amount')
                            ->label('Suprimentos')
                            ->prefix('R$')
                            ->numeric()
                            ->readOnly()
                            ->default(0),

                        TextInput::make('withdraw_amount')
                            ->label('Sangrias')
                            ->prefix('R$')
                            ->numeric()
                            ->readOnly()
                            ->default(0),

                        TextInput::make('expected_amount')
                            ->label('Valor Esperado')
                            ->prefix('R$')
                            ->numeric()
                            ->readOnly()
                            ->default(0),

                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}