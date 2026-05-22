<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Dados do Cliente')
                    ->schema([

                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'pf' => 'Pessoa Física',
                                'pj' => 'Pessoa Jurídica',
                            ])
                            ->default('pf')
                            ->required(),

                        TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        TextInput::make('document')
                            ->label('CPF/CNPJ'),

                        TextInput::make('email')
                            ->label('E-mail')
                            ->email(),

                        TextInput::make('phone')
                            ->label('Telefone')
                            ->tel(),

                        TextInput::make('whatsapp')
                            ->label('WhatsApp'),

                        DatePicker::make('birth_date')
                            ->label('Data de Nascimento'),

                        TextInput::make('credit_limit')
                            ->label('Limite de Crédito')
                            ->numeric()
                            ->prefix('R$')
                            ->default(0),

                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->default(true),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

                Section::make('Endereço')
                    ->schema([

                        TextInput::make('zipcode')
                            ->label('CEP'),

                        TextInput::make('address')
                            ->label('Endereço'),

                        TextInput::make('number')
                            ->label('Número'),

                        TextInput::make('district')
                            ->label('Bairro'),

                        TextInput::make('city')
                            ->label('Cidade'),

                        TextInput::make('state')
                            ->label('Estado'),

                    ])
                    ->columns(3),

            ]);
    }
}