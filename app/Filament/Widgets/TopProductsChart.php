<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TopProductsChart extends ChartWidget
{
    protected ?string $heading = 'Top 10 Produtos Mais Vendidos';

    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $user = Filament::auth()->user();

        $query = SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select(
                'products.name',
                DB::raw('SUM(sale_items.quantity) as total_vendido')
            )
            ->groupBy('products.name')
            ->orderByDesc('total_vendido')
            ->limit(10);

        if (! $user->is_master_admin) {
            $query->where('sale_items.company_id', $user->company_id);
        }

        $products = $query->get();

        return [
            'datasets' => [
                [
                    'label' => 'Quantidade Vendida',
                    'data' => $products->pluck('total_vendido')->toArray(),
                ],
            ],

            'labels' => $products->pluck('name')->toArray(),
        ];
    }

    protected function getOptions(): array
{
    return [
        'indexAxis' => 'y',
        'plugins' => [
            'legend' => [
                'display' => false,
            ],
        ],
    ];
}

protected function getType(): string
{
    return 'bar';
}
}