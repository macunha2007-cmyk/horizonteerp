<?php

namespace App\Filament\Resources\ChartOfAccounts\Schemas;

use App\Models\ChartOfAccount;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ChartOfAccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('code')
                    ->label('Código'),

                TextEntry::make('name')
                    ->label('Conta'),

                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'receita' => 'Receita',
                        'despesa' => 'Despesa',
                        'ativo' => 'Ativo',
                        'passivo' => 'Passivo',
                        'patrimonio' => 'Patrimônio',
                        default => $state,
                    }),

                TextEntry::make('parent.name')
                    ->label('Conta Pai')
                    ->placeholder('-'),

                IconEntry::make('active')
                    ->label('Conta Ativa')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),

                TextEntry::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i'),

                TextEntry::make('deleted_at')
                    ->label('Excluído em')
                    ->dateTime('d/m/Y H:i')
                    ->visible(fn (ChartOfAccount $record): bool => $record->trashed()),

            ]);
    }
}