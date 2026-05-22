<?php

namespace App\Filament\Resources\ServiceOrders\Pages;

use App\Filament\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\AccountReceivable;
use App\Models\CashFlow;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateServiceOrder extends CreateRecord
{
    protected static string $resource = ServiceOrderResource::class;

    protected function afterCreate(): void
    {
        $serviceOrder = $this->record;

        $serviceOrder->recalculateTotal();
        $serviceOrder->refresh();

        $amount = $serviceOrder->total_amount ?? 0;

        AccountReceivable::create([
            'company_id' => $serviceOrder->company_id,
            'customer_id' => $serviceOrder->customer_id,
            'description' => $serviceOrder->title,
            'amount' => $amount,
            'due_date' => now(),
            'status' => 'pendente',
            'payment_method' => null,
            'notes' => 'Gerado automaticamente pela OS #' . $serviceOrder->id,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        CashFlow::create([
            'company_id' => $serviceOrder->company_id,
            'type' => 'entrada',
            'description' => $serviceOrder->title,
            'amount' => $amount,
            'movement_date' => now(),
            'category' => 'ordem_servico',
            'payment_method' => null,
            'notes' => 'Gerado automaticamente pela OS #' . $serviceOrder->id,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        Notification::make()
            ->title('Ordem de Serviço criada com sucesso')
            ->success()
            ->send();
    }
}