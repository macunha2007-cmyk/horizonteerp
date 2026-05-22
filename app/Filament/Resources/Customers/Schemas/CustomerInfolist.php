<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pf' => 'Pessoa Física',
                        'pj' => 'Pessoa Jurídica',
                        default => $state,
                    }),

                TextEntry::make('name')
                    ->label('Nome'),

                TextEntry::make('document')
                    ->label('CPF/CNPJ')
                    ->placeholder('-'),

                TextEntry::make('email')
                    ->label('E-mail')
                    ->placeholder('-'),

                TextEntry::make('phone')
                    ->label('Telefone')
                    ->placeholder('-'),

                TextEntry::make('whatsapp')
                    ->label('WhatsApp')
                    ->placeholder('-'),

                TextEntry::make('birth_date')
                    ->label('Data de Nascimento')
                    ->date('d/m/Y')
                    ->placeholder('-'),

                TextEntry::make('credit_limit')
                    ->label('Limite de Crédito')
                    ->money('BRL'),

                TextEntry::make('zipcode')
                    ->label('CEP')
                    ->placeholder('-'),

                TextEntry::make('address')
                    ->label('Endereço')
                    ->placeholder('-'),

                TextEntry::make('number')
                    ->label('Número')
                    ->placeholder('-'),

                TextEntry::make('district')
                    ->label('Bairro')
                    ->placeholder('-'),

                TextEntry::make('city')
                    ->label('Cidade')
                    ->placeholder('-'),

                TextEntry::make('state')
                    ->label('Estado')
                    ->placeholder('-'),

                IconEntry::make('is_active')
                    ->label('Ativo')
                    ->boolean(),

                TextEntry::make('notes')
                    ->label('Observações')
                    ->placeholder('-')
                    ->columnSpanFull(),

                TextEntry::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i'),

            ]);
    }
}