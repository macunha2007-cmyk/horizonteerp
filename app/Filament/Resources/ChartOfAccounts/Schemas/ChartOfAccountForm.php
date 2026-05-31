<?php

namespace App\Filament\Resources\ChartOfAccounts\Schemas;

use App\Models\ChartOfAccount;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ChartOfAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Hidden::make('company_id')
                    ->default(
                        fn () => Filament::auth()->user()?->company_id
                    ),

                Section::make('Dados da Conta')
                    ->schema([

                        TextInput::make('code')
                            ->label('Código')
                            ->placeholder('1.01.001')
                            ->maxLength(50),

                        TextInput::make('name')
                            ->label('Nome da Conta')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'receita' => 'Receita',
                                'despesa' => 'Despesa',
                                'ativo' => 'Ativo',
                                'passivo' => 'Passivo',
                                'patrimonio' => 'Patrimônio Líquido',
                            ])
                            ->required(),

                        Select::make('parent_id')
                            ->label('Conta Pai')
                            ->options(
                                ChartOfAccount::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable()
                            ->preload(),

                        Toggle::make('active')
                            ->label('Conta Ativa')
                            ->default(true),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}