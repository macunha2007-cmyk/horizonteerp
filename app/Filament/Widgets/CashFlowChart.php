<?php

namespace App\Filament\Widgets;

use App\Models\CashFlow;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;

class CashFlowChart extends ChartWidget
{
    protected ?string $heading = 'Fluxo de Caixa - Últimos 6 Meses';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $user = Filament::auth()->user();

        $labels = [];
        $entradas = [];
        $saidas = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = now()->subMonths($i);

            $entradaQuery = CashFlow::query()
                ->where('type', 'entrada')
                ->whereYear('movement_date', $date->year)
                ->whereMonth('movement_date', $date->month);

            $saidaQuery = CashFlow::query()
                ->where('type', 'saida')
                ->whereYear('movement_date', $date->year)
                ->whereMonth('movement_date', $date->month);

            if (! $user->is_master_admin) {
                $entradaQuery->where('company_id', $user->company_id);
                $saidaQuery->where('company_id', $user->company_id);
            }

            $labels[] = $date->format('m/Y');

            $entradas[] = round(
                $entradaQuery->sum('amount'),
                2
            );

            $saidas[] = round(
                $saidaQuery->sum('amount'),
                2
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Entradas',
                    'data' => $entradas,
                ],
                [
                    'label' => 'Saídas',
                    'data' => $saidas,
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}