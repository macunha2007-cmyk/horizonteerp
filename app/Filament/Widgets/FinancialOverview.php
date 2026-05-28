<?php

namespace App\Filament\Widgets;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use App\Models\CashFlow;
use App\Models\Product;
use App\Models\ServiceOrder;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = Filament::auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Queries base multiempresa
        |--------------------------------------------------------------------------
        */

        $receberQuery = AccountReceivable::query();
        $pagarQuery = AccountPayable::query();
        $cashFlowQuery = CashFlow::query();
        $serviceOrderQuery = ServiceOrder::query();
        $productQuery = Product::query();

        /*
        |--------------------------------------------------------------------------
        | Filtra empresa
        |--------------------------------------------------------------------------
        */

        if (! $user->is_master_admin) {

            $receberQuery->where('company_id', $user->company_id);

            $pagarQuery->where('company_id', $user->company_id);

            $cashFlowQuery->where('company_id', $user->company_id);

            $serviceOrderQuery->where('company_id', $user->company_id);

            $productQuery->where('company_id', $user->company_id);
        }

        /*
        |--------------------------------------------------------------------------
        | Dados dashboard
        |--------------------------------------------------------------------------
        */

        $totalReceber = $receberQuery
            ->where('status', 'pendente')
            ->sum('amount');

        $totalPagar = $pagarQuery
            ->where('status', 'pendente')
            ->sum('amount');

        $entradasMes = $cashFlowQuery
            ->where('type', 'entrada')
            ->whereMonth('movement_date', now()->month)
            ->sum('amount');

        $saidasMes = $cashFlowQuery
            ->where('type', 'saida')
            ->whereMonth('movement_date', now()->month)
            ->sum('amount');

        $osAbertas = $serviceOrderQuery
            ->where('status', 'aberta')
            ->count();

        $baixoEstoque = $productQuery
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->where('type', 'produto')
            ->count();

        $stats = [];

        /*
        |--------------------------------------------------------------------------
        | Financeiro
        |--------------------------------------------------------------------------
        */

        if (
            $user->is_master_admin
            || $user->hasRole('admin_empresa')
            || $user->hasRole('financeiro')
        ) {

            $stats[] = Stat::make(
                'A Receber',
                'R$ ' . number_format($totalReceber, 2, ',', '.')
            )
                ->description('Contas pendentes')
                ->color('success')
                ->url('/admin/account-receivables');

            $stats[] = Stat::make(
                'A Pagar',
                'R$ ' . number_format($totalPagar, 2, ',', '.')
            )
                ->description('Despesas pendentes')
                ->color('danger')
                ->url('/admin/account-payables');

            $stats[] = Stat::make(
                'Entradas do Mês',
                'R$ ' . number_format($entradasMes, 2, ',', '.')
            )
                ->description('Fluxo de entrada')
                ->color('success')
                ->url('/admin/cash-flows');

            $stats[] = Stat::make(
                'Saídas do Mês',
                'R$ ' . number_format($saidasMes, 2, ',', '.')
            )
                ->description('Fluxo de saída')
                ->color('danger')
                ->url('/admin/cash-flows');
        }

        /*
        |--------------------------------------------------------------------------
        | Vendas / OS
        |--------------------------------------------------------------------------
        */

        if (
            $user->is_master_admin
            || $user->hasRole('admin_empresa')
            || $user->hasRole('vendedor')
        ) {

            $stats[] = Stat::make(
                'OS Abertas',
                $osAbertas
            )
                ->description('Ordens em andamento')
                ->color('warning')
                ->url('/admin/service-orders');
        }

        /*
        |--------------------------------------------------------------------------
        | Estoque
        |--------------------------------------------------------------------------
        */

        if (
            $user->is_master_admin
            || $user->hasRole('admin_empresa')
            || $user->hasRole('estoque')
        ) {

            $stats[] = Stat::make(
                'Baixo Estoque',
                $baixoEstoque
            )
                ->description('Produtos abaixo do mínimo')
                ->color('danger')
                ->url('/admin/products');
        }

        return $stats;
    }
}