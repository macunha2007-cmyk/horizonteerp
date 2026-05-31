<?php

namespace App\Filament\Resources\AccountReceivables\Schemas;

use App\Models\ChartOfAccount;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccountReceivableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Conta a Receber')
                    ->schema([

                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload(),

                        TextInput::make('description')
                            ->label('Descrição')
                            ->required(),

                        Select::make('chart_of_account_id')
                            ->label('Plano de Conta')
                            ->options(function () {
                                $query = ChartOfAccount::query()
                                    ->where('type', 'receita')
                                    ->where('active', true)
                                    ->orderBy('code');

                                $user = Filament::auth()->user();

                                if (! $user?->is_master_admin) {
                                    $query->where('company_id', $user->company_id);
                                }

                                return $query->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('amount')
                            ->label('Valor')
                            ->numeric()
                            ->prefix('R$')
                            ->step(0.01)
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        DatePicker::make('due_date')
                            ->label('Vencimento')
                            ->required(),

                        DatePicker::make('payment_date')
                            ->label('Data Pagamento'),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'pendente' => 'Pendente',
                                'pago' => 'Pago',
                                'vencido' => 'Vencido',
                                'cancelado' => 'Cancelado',
                            ])
                            ->default('pendente')
                            ->required(),

                        Select::make('payment_method')
                            ->label('Forma de Pagamento')
                            ->options([
                                'pix' => 'PIX',
                                'dinheiro' => 'Dinheiro',
                                'cartao' => 'Cartão',
                                'boleto' => 'Boleto',
                                'transferencia' => 'Transferência',
                            ]),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),
            ]);
    }
}