<?php

namespace App\Filament\Pages;

use App\Models\AccountPayable;
use App\Models\AccountReceivable;
use BackedEnum;
use Filament\Pages\Page;

class CashFlowManager extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Fluxo Gerencial';

    protected static string|\UnitEnum|null $navigationGroup = 'Financeiro';

    protected string $view = 'filament.pages.cash-flow-manager';

    public float $receber = 0;
    public float $pagar = 0;
    public float $saldoProjetado = 0;

    public float $faturamentoMes = 0;
    public float $recebidoMes = 0;
    public float $pagoMes = 0;
    public float $lucroMes = 0;

    public int $contasReceberVencidas = 0;
    public int $contasPagarVencidas = 0;

    public function getHeading(): string
    {
        return '';
    }

    public function mount(): void
    {
        $this->receber = (float) AccountReceivable::query()
            ->where('status', 'pendente')
            ->sum('amount');

        $this->pagar = (float) AccountPayable::query()
            ->where('status', 'pendente')
            ->sum('amount');

        $this->saldoProjetado = $this->receber - $this->pagar;

        $this->faturamentoMes = (float) AccountReceivable::query()
            ->whereMonth('due_date', now()->month)
            ->whereYear('due_date', now()->year)
            ->sum('amount');

        $this->recebidoMes = (float) AccountReceivable::query()
            ->where('status', 'pago')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $this->pagoMes = (float) AccountPayable::query()
            ->where('status', 'pago')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $this->lucroMes = $this->recebidoMes - $this->pagoMes;

        $this->contasReceberVencidas = AccountReceivable::query()
            ->where('status', 'pendente')
            ->whereDate('due_date', '<', today())
            ->count();

        $this->contasPagarVencidas = AccountPayable::query()
            ->where('status', 'pendente')
            ->whereDate('due_date', '<', today())
            ->count();
    }
}