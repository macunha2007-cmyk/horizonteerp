<?php

namespace App\Filament\Widgets;

use App\Models\CashFlow;
use Filament\Widgets\ChartWidget;

class FinancialChart extends ChartWidget
{
    protected ?string $heading = 'Fluxo Financeiro';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = [];
        $entradas = [];
        $saidas = [];

        for ($month = 1; $month <= 12; $month++) {

            $labels[] = mb_strtoupper(
                now()->startOfYear()->addMonths($month - 1)->translatedFormat('M')
            );

            $entradas[] = CashFlow::where('type', 'entrada')
                ->whereMonth('movement_date', $month)
                ->whereYear('movement_date', now()->year)
                ->sum('amount');

            $saidas[] = CashFlow::where('type', 'saida')
                ->whereMonth('movement_date', $month)
                ->whereYear('movement_date', now()->year)
                ->sum('amount');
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
        return 'line';
    }
}