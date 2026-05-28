<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /*
                |--------------------------------------------------------------------------
                | Dados da Venda
                |--------------------------------------------------------------------------
                */

                Section::make('Dados da Venda')
                    ->schema([

                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->columnSpan(2),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'aberta' => 'Aberta',
                                'finalizada' => 'Finalizada',
                                'cancelada' => 'Cancelada',
                            ])
                            ->default('aberta')
                            ->required(),

                        Select::make('payment_method')
                            ->label('Pagamento')
                            ->options([
                                'pix' => 'PIX',
                                'dinheiro' => 'Dinheiro',
                                'cartao' => 'Cartão',
                                'boleto' => 'Boleto',
                                'transferencia' => 'Transferência',
                            ])
                            ->live(),

                        TextInput::make('discount_amount')
                            ->label('Desconto')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0),

                        /*
                        |--------------------------------------------------------------------------
                        | Valor pago
                        |--------------------------------------------------------------------------
                        */

                        TextInput::make('paid_amount')
                            ->label('Valor Pago')
                            ->prefix('R$')
                            ->numeric()
                            ->default(0)
                            ->visible(fn (callable $get) =>
                                $get('payment_method') === 'dinheiro'
                            ),

                        /*
                        |--------------------------------------------------------------------------
                        | Troco
                        |--------------------------------------------------------------------------
                        */

                        TextInput::make('change_amount')
                            ->label('Troco')
                            ->prefix('R$')
                            ->readOnly()
                            ->dehydrated(false)
                            ->visible(fn (callable $get) =>
                                $get('payment_method') === 'dinheiro'
                            ),

                    ])
                    ->columns(4)
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | Itens
                |--------------------------------------------------------------------------
                */

                Section::make('Itens da Venda')
                    ->schema([

                        Repeater::make('items')
                            ->relationship()
                            ->label('Produtos')
                            ->schema([

                                Select::make('product_id')
                                    ->label('Produto')
                                    ->relationship('product', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {

                                        $product = Product::find($state);

                                        if ($product) {

                                            $set('description', $product->name);

                                            $set('unit_price', $product->sale_price);

                                            $set('total_price', $product->sale_price);
                                        }
                                    })
                                    ->required()
                                    ->columnSpan(4),

                                TextInput::make('description')
                                    ->label('Descrição')
                                    ->required()
                                    ->columnSpan(3),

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
                                    ->label('Preço')
                                    ->prefix('R$')
                                    ->numeric()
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
                                    ->prefix('R$')
                                    ->numeric()
                                    ->readOnly()
                                    ->dehydrated()
                                    ->columnSpan(2),

                            ])
                            ->columns(12)
                            ->addActionLabel('Adicionar Produto')
                            ->columnSpanFull()
                            ->live(),

                    ])
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | Observações
                |--------------------------------------------------------------------------
                */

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