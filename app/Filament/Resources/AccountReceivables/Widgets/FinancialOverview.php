<?php

namespace App\Filament\Resources\AccountReceivables\Widgets;

use App\Models\AccountReceivable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalReceber = AccountReceivable::where('status', 'pendente')
            ->sum('amount');

        $totalVencido = AccountReceivable::where('status', 'vencido')
            ->sum('amount');

        $recebidoMes = AccountReceivable::where('status', 'pago')
            ->whereMonth('payment_date', now()->month)
            ->sum('amount');

        $proximosVencimentos = AccountReceivable::where('status', 'pendente')
            ->whereBetween('due_date', [
                now(),
                now()->addDays(7),
            ])
            ->count();

        return [

            Stat::make(
                'Total a Receber',
                'R$ ' . number_format($totalReceber, 2, ',', '.')
            ),

            Stat::make(
                'Vencido',
                'R$ ' . number_format($totalVencido, 2, ',', '.')
            ),

            Stat::make(
                'Recebido no Mês',
                'R$ ' . number_format($recebidoMes, 2, ',', '.')
            ),

            Stat::make(
                'Próximos Vencimentos',
                $proximosVencimentos
            ),

        ];
    }
}