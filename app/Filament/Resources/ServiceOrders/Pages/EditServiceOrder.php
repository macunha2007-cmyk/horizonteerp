<?php

namespace App\Filament\Resources\ServiceOrders\Pages;

use App\Filament\Resources\ServiceOrders\ServiceOrderResource;
use App\Models\AccountReceivable;
use App\Models\CashFlow;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditServiceOrder extends EditRecord
{
    protected static string $resource = ServiceOrderResource::class;

    protected function afterSave(): void
    {
        $serviceOrder = $this->record;

        AccountReceivable::where('notes', 'Gerado automaticamente pela OS #' . $serviceOrder->id)
            ->update([
                'customer_id' => $serviceOrder->customer_id,
                'description' => $serviceOrder->title,
                'amount' => $serviceOrder->total_amount,
                'updated_by' => auth()->id(),
            ]);

        CashFlow::where('notes', 'Gerado automaticamente pela OS #' . $serviceOrder->id)
            ->update([
                'description' => $serviceOrder->title,
                'amount' => $serviceOrder->total_amount,
                'updated_by' => auth()->id(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->label('Visualizar'),
            DeleteAction::make()->label('Excluir'),
            ForceDeleteAction::make()->label('Excluir Permanentemente'),
            RestoreAction::make()->label('Restaurar'),
        ];
    }
}