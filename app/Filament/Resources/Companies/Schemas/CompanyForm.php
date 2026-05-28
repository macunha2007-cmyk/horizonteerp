<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Dados da Empresa')
                    ->schema([
                        TextInput::make('name')
                            ->label('Razão Social')
                            ->required(),

                        TextInput::make('trade_name')
                            ->label('Nome Fantasia'),

                        TextInput::make('document')
                            ->label('CNPJ/CPF')
                            ->required(),

                        TextInput::make('email')
                            ->label('E-mail')
                            ->email(),

                        TextInput::make('phone')
                            ->label('Telefone')
                            ->tel(),

                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->directory('companies/logos'),

                        Toggle::make('is_active')
                            ->label('Ativa')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Módulos Liberados')
                    ->description('Escolha quais módulos esta empresa poderá utilizar.')
                    ->schema([
                        CheckboxList::make('modules')
                            ->label('Módulos')
                            ->relationship('modules', 'name')
                            ->columns(3)
                            ->searchable()
                            ->bulkToggleable(),
                    ])
                    ->columnSpanFull(),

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