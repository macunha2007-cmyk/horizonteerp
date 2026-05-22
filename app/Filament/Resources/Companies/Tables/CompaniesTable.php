<?php

namespace App\Filament\Resources\Companies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompaniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Razão Social')->searchable()->sortable(),
                TextColumn::make('trade_name')->label('Nome Fantasia')->searchable(),
                TextColumn::make('document')->label('CNPJ/CPF')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('city')->label('Cidade')->searchable(),
                TextColumn::make('state')->label('UF')->searchable(),
                IconColumn::make('is_active')->label('Ativa')->boolean(),
                TextColumn::make('created_at')->label('Criado em')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->recordActions([
                ViewAction::make()->label('Visualizar'),
                EditAction::make()->label('Editar'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Excluir'),
                ]),
            ]);
    }
}