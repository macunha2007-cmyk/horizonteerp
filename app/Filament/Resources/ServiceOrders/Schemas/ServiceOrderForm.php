<?php

namespace App\Filament\Resources\ServiceOrders\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ordem de Serviço')
                    ->schema([
                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('number')
                            ->label('Número'),

                        TextInput::make('title')
                            ->label('Título')
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aberta' => 'Aberta',
                                'em_andamento' => 'Em andamento',
                                'finalizada' => 'Finalizada',
                                'cancelada' => 'Cancelada',
                            ])
                            ->default('aberta')
                            ->required(),

                        DatePicker::make('opened_at')
                            ->label('Data Abertura'),

                        DatePicker::make('closed_at')
                            ->label('Data Fechamento'),

                        TextInput::make('total_amount')
                            ->label('Valor Total')
                            ->numeric()
                            ->prefix('R$')
                            ->step(0.01)
                            ->minValue(0)
                            ->default(0)
                            ->disabled(),

                        Textarea::make('description')
                            ->label('Descrição')
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Section::make('Itens da Ordem')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->label('Itens')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produto/Serviço')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if (! $state) {
                                            return;
                                        }

                                        $product = Product::find($state);

                                        if ($product) {
                                            $set('description', $product->name);
                                            $set('unit_price', $product->sale_price);
                                            $set('total_price', $product->sale_price);
                                        }
                                    })
                                    ->columnSpan(4),

                                TextInput::make('description')
                                    ->label('Descrição')
                                    ->required()
                                    ->columnSpan(4),

                                TextInput::make('quantity')
                                    ->label('Qtd')
                                    ->numeric()
                                    ->default(1)
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $quantity = (float) ($state ?: 0);
                                        $unitPrice = (float) ($get('unit_price') ?: 0);

                                        $set('total_price', $quantity * $unitPrice);
                                    })
                                    ->columnSpan(1),

                                TextInput::make('unit_price')
                                    ->label('Valor Unitário')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->step(0.01)
                                    ->default(0)
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        $quantity = (float) ($get('quantity') ?: 0);
                                        $unitPrice = (float) ($state ?: 0);

                                        $set('total_price', $quantity * $unitPrice);
                                    })
                                    ->columnSpan(2),

                                TextInput::make('total_price')
                                    ->label('Total')
                                    ->numeric()
                                    ->prefix('R$')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(1),
                            ])
                            ->columns(12)
                            ->addActionLabel('Adicionar Item')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string =>
                                $state['description'] ?? 'Novo Item'
                            )
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}