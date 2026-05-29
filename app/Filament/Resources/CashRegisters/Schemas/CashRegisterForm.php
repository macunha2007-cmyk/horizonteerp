<?php

namespace App\Filament\Resources\CashRegisters\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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

                Section::make('Abertura do Caixa')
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
                    ->columns(3),

                Section::make('Movimentações')
                    ->schema([

                        TextInput::make('sales_amount')
                            ->label('Total Vendido')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0),

                        TextInput::make('supply_amount')
                            ->label('Suprimento')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0),

                        TextInput::make('withdraw_amount')
                            ->label('Sangria')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0),

                    ])
                    ->columns(3),

                Section::make('Fechamento do Caixa')
                    ->schema([

                        DateTimePicker::make('closed_at')
                            ->label('Fechado em'),

                        TextInput::make('expected_amount')
                            ->label('Valor Esperado')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0),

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

                    ])
                    ->columns(4),

                Section::make('Observações')
                    ->schema([

                        Textarea::make('notes')
                            ->label('Observações')
                            ->rows(3)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),
            ]);
    }
}