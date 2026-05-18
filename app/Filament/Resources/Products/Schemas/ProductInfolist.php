<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('category.name')
                    ->label('Categoria')
                    ->placeholder('-'),

                TextEntry::make('name')
                    ->label('Nome'),

                TextEntry::make('sku')
                    ->label('SKU')
                    ->placeholder('-'),

                TextEntry::make('barcode')
                    ->label('Código de Barras')
                    ->placeholder('-'),

                TextEntry::make('description')
                    ->label('Descrição')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'produto' => 'Produto',
                        'servico' => 'Serviço',
                        default => $state,
                    }),

                TextEntry::make('cost_price')
                    ->label('Preço de Custo')
                    ->money('BRL'),

                TextEntry::make('sale_price')
                    ->label('Preço de Venda')
                    ->money('BRL'),

                TextEntry::make('stock_quantity')
                    ->label('Quantidade em Estoque'),

                TextEntry::make('minimum_stock')
                    ->label('Estoque Mínimo'),

                IconEntry::make('is_active')
                    ->label('Ativo')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),

            ]);
    }
}