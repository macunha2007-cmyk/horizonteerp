<?php

namespace App\Filament\Widgets;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use App\Models\CashFlow;
use App\Models\CashRegister;
use App\Models\Product;
use App\Models\Sale;
use App\Models\ServiceOrder;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinancialOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = Filament::auth()->user();

        $companyId = $user->company_id;

        $totalReceber = AccountReceivable::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'pendente')
            ->sum('amount');

        $totalPagar = AccountPayable::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'pendente')
            ->sum('amount');

        $entradasMes = CashFlow::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('type', 'entrada')
            ->whereMonth('movement_date', now()->month)
            ->whereYear('movement_date', now()->year)
            ->sum('amount');

        $saidasMes = CashFlow::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('type', 'saida')
            ->whereMonth('movement_date', now()->month)
            ->whereYear('movement_date', now()->year)
            ->sum('amount');

        $caixaAberto = CashRegister::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'aberto')
            ->exists();

        $vendasHoje = Sale::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'finalizada')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $osAbertas = ServiceOrder::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'aberta')
            ->count();

        $osEmAndamento = ServiceOrder::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'em_andamento')
            ->count();

        $osFinalizadasHoje = ServiceOrder::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'finalizada')
            ->whereDate('updated_at', today())
            ->count();

        $faturamentoOsHoje = ServiceOrder::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', 'finalizada')
            ->whereDate('updated_at', today())
            ->sum('total_amount');

        $baixoEstoque = Product::query()
            ->when(! $user->is_master_admin, fn ($q) => $q->where('company_id', $companyId))
            ->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->where('type', 'produto')
            ->count();

        return [
            Stat::make('Caixa', $caixaAberto ? 'ABERTO' : 'FECHADO')
                ->description('Situação atual')
                ->color($caixaAberto ? 'success' : 'danger')
                ->url('/admin/cash-registers'),

            Stat::make('Vendas Hoje', 'R$ ' . number_format($vendasHoje, 2, ',', '.'))
                ->description('Faturamento do PDV')
                ->color('success')
                ->url('/admin/sales'),

            Stat::make('A Receber', 'R$ ' . number_format($totalReceber, 2, ',', '.'))
                ->description('Contas pendentes')
                ->color('success')
                ->url('/admin/account-receivables'),

            Stat::make('A Pagar', 'R$ ' . number_format($totalPagar, 2, ',', '.'))
                ->description('Despesas pendentes')
                ->color('danger')
                ->url('/admin/account-payables'),

            Stat::make('Entradas do Mês', 'R$ ' . number_format($entradasMes, 2, ',', '.'))
                ->description('Fluxo de entrada')
                ->color('success')
                ->url('/admin/cash-flows'),

            Stat::make('Saídas do Mês', 'R$ ' . number_format($saidasMes, 2, ',', '.'))
                ->description('Fluxo de saída')
                ->color('danger')
                ->url('/admin/cash-flows'),

            Stat::make('OS Abertas', $osAbertas)
                ->description('Aguardando execução')
                ->color('warning')
                ->url('/admin/service-orders'),

            Stat::make('OS Em Andamento', $osEmAndamento)
                ->description('Ordens em execução')
                ->color('info')
                ->url('/admin/service-orders'),

            Stat::make('OS Finalizadas Hoje', $osFinalizadasHoje)
                ->description('Concluídas hoje')
                ->color('success')
                ->url('/admin/service-orders'),

            Stat::make('Faturamento OS Hoje', 'R$ ' . number_format($faturamentoOsHoje, 2, ',', '.'))
                ->description('Ordens concluídas hoje')
                ->color('success')
                ->url('/admin/service-orders'),

            Stat::make('Baixo Estoque', $baixoEstoque)
                ->description('Produtos abaixo do mínimo')
                ->color('danger')
                ->url('/admin/products'),
        ];
    }
}