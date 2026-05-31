<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected ?string $heading = 'Vendas dos Últimos 7 Dias';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $user = Filament::auth()->user();

        $labels = [];
        $values = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = now()->subDays($i);

            $query = Sale::query()
                ->where('status', 'finalizada')
                ->whereDate('created_at', $date);

            if (! $user->is_master_admin) {
                $query->where('company_id', $user->company_id);
            }

            $total = $query->sum('total_amount');

            $labels[] = $date->format('d/m');
            $values[] = round($total, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Vendas',
                    'data' => $values,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}