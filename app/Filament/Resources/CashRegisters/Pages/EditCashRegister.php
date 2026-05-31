<?php

namespace App\Filament\Resources\CashRegisters\Pages;

use App\Filament\Resources\CashRegisters\CashRegisterResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCashRegister extends EditRecord
{
    protected static string $resource = CashRegisterResource::class;

    protected function getHeaderActions(): array
    {
        return [

            Action::make('suprimento')
                ->label('Suprimento')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->visible(fn () => $this->record->status === 'aberto')
                ->form([
                    TextInput::make('amount')
                        ->label('Valor do Suprimento')
                        ->prefix('R$')
                        ->numeric()
                        ->required(),

                    Textarea::make('notes')
                        ->label('Observação')
                        ->rows(3),
                ])
                ->action(function (array $data) {

                    $this->record->supply_amount =
                        (float) $this->record->supply_amount + (float) $data['amount'];

                    if (! empty($data['notes'])) {
                        $this->record->notes .= "\nSuprimento: R$ {$data['amount']} - {$data['notes']}";
                    }

                    $this->record->save();

                    Notification::make()
                        ->title('Suprimento lançado com sucesso')
                        ->success()
                        ->send();
                }),

            Action::make('sangria')
                ->label('Sangria')
                ->icon('heroicon-o-minus-circle')
                ->color('danger')
                ->visible(fn () => $this->record->status === 'aberto')
                ->form([
                    TextInput::make('amount')
                        ->label('Valor da Sangria')
                        ->prefix('R$')
                        ->numeric()
                        ->required(),

                    Textarea::make('notes')
                        ->label('Observação')
                        ->rows(3),
                ])
                ->action(function (array $data) {

                    $this->record->withdraw_amount =
                        (float) $this->record->withdraw_amount + (float) $data['amount'];

                    if (! empty($data['notes'])) {
                        $this->record->notes .= "\nSangria: R$ {$data['amount']} - {$data['notes']}";
                    }

                    $this->record->save();

                    Notification::make()
                        ->title('Sangria lançada com sucesso')
                        ->success()
                        ->send();
                }),

            Action::make('fechar_caixa')
                ->label('Fechar Caixa')
                ->icon('heroicon-o-lock-closed')
                ->color('warning')
                ->visible(fn () => $this->record->status === 'aberto')
                ->form([
                    TextInput::make('counted_amount')
                        ->label('Valor Conferido')
                        ->prefix('R$')
                        ->numeric()
                        ->default(fn () => $this->record->expected_amount)
                        ->required(),

                    Textarea::make('notes')
                        ->label('Observações')
                        ->rows(3),
                ])
                ->action(function (array $data) {

                    $this->record->counted_amount = $data['counted_amount'];
                    $this->record->difference_amount =
                        $data['counted_amount'] - $this->record->expected_amount;

                    $this->record->status = 'fechado';
                    $this->record->closed_at = now();

                    if (! empty($data['notes'])) {
                        $this->record->notes .= "\nFechamento: {$data['notes']}";
                    }

                    $this->record->save();

                    Notification::make()
                        ->title('Caixa fechado com sucesso')
                        ->success()
                        ->send();
                }),

            Action::make('imprimir')
                ->label('Imprimir Fechamento')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn () => route('cash-registers.report', $this->record))
                ->openUrlInNewTab(),

            DeleteAction::make()
                ->label('Excluir'),
        ];
    }
}