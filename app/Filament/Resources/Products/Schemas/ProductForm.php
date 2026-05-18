<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Produto')
                    ->schema([

                        Select::make('category_id')
                            ->label('Categoria')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        TextInput::make('sku')
                            ->label('SKU'),

                        TextInput::make('barcode')
                            ->label('Código de Barras'),

                        Textarea::make('description')
                            ->label('Descrição')
                            ->columnSpanFull(),

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'produto' => 'Produto',
                                'servico' => 'Serviço',
                            ])
                            ->default('produto')
                            ->required(),

                    ])
                    ->columns(2),

                Section::make('Financeiro')
                    ->schema([

                        TextInput::make('cost_price')
                            ->label('Preço de Custo')
                            ->numeric()
                            ->prefix('R$')
                            ->default(0),

                        TextInput::make('sale_price')
                            ->label('Preço de Venda')
                            ->numeric()
                            ->prefix('R$')
                            ->default(0),

                    ])
                    ->columns(2),

                Section::make('Estoque')
                    ->schema([

                        TextInput::make('stock_quantity')
                            ->label('Quantidade em Estoque')
                            ->numeric()
                            ->default(0),

                        TextInput::make('minimum_stock')
                            ->label('Estoque Mínimo')
                            ->numeric()
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->default(true),

                    ])
                    ->columns(2),

            ]);
    }
}