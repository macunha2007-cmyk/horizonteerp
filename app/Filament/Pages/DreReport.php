<?php

namespace App\Filament\Pages;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use App\Models\ChartOfAccount;
use BackedEnum;
use Filament\Pages\Page;

class DreReport extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static string|\UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?string $navigationLabel = 'DRE';

    protected static ?string $title = 'DRE - Demonstrativo de Resultado';

    protected string $view = 'filament.pages.dre-report';

    public string $startDate;

    public string $endDate;

    public float $totalReceitas = 0;

    public float $totalDespesas = 0;

    public float $lucroLiquido = 0;

    public array $receitasPorConta = [];

    public array $despesasPorConta = [];

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->endOfMonth()->format('Y-m-d');

        $this->loadData();
    }

    public function updatedStartDate(): void
    {
        $this->loadData();
    }

    public function updatedEndDate(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $this->receitasPorConta = ChartOfAccount::query()
            ->where('type', 'receita')
            ->where('active', true)
            ->get()
            ->map(function ($account) {
                $total = AccountReceivable::query()
                    ->where('chart_of_account_id', $account->id)
                    ->where('status', 'pago')
                    ->whereBetween('payment_date', [$this->startDate, $this->endDate])
                    ->sum('amount');

                return [
                    'code' => $account->code,
                    'name' => $account->name,
                    'total' => (float) $total,
                ];
            })
            ->filter(fn ($item) => $item['total'] > 0)
            ->values()
            ->toArray();

        $this->despesasPorConta = ChartOfAccount::query()
            ->where('type', 'despesa')
            ->where('active', true)
            ->get()
            ->map(function ($account) {
                $total = AccountPayable::query()
                    ->where('chart_of_account_id', $account->id)
                    ->where('status', 'pago')
                    ->whereBetween('payment_date', [$this->startDate, $this->endDate])
                    ->sum('amount');

                return [
                    'code' => $account->code,
                    'name' => $account->name,
                    'total' => (float) $total,
                ];
            })
            ->filter(fn ($item) => $item['total'] > 0)
            ->values()
            ->toArray();

        $this->totalReceitas = collect($this->receitasPorConta)->sum('total');
        $this->totalDespesas = collect($this->despesasPorConta)->sum('total');
        $this->lucroLiquido = $this->totalReceitas - $this->totalDespesas;
    }
}