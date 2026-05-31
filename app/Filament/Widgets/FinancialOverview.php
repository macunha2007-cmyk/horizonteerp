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

        $receber