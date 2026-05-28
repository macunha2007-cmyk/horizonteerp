<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Dados do Usuário')
                    ->schema([

                        Select::make('company_id')
                            ->label('Empresa')
                            ->relationship('company', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->visible(fn () => Filament::auth()->user()?->is_master_admin),

                        Toggle::make('is_master_admin')
                            ->label('Master Admin')
                            ->default(false)
                            ->visible(fn () => Filament::auth()->user()?->is_master_admin),

                        Select::make('roles')
                            ->label('Cargo')
                            ->relationship('roles', 'name')
                            ->multiple(false)
                            ->preload()
                            ->searchable(),

                        TextInput::make('name')
                            ->label('Nome')
                            ->required(),

                        TextInput::make('email')
                            ->label('E-mail')
                            ->email()
                            ->required(),

                        DateTimePicker::make('email_verified_at')
                            ->label('E-mail Verificado em'),

                        TextInput::make('password')
                            ->label('Senha')
                            ->password()
                            ->dehydrateStateUsing(
                                fn ($state) => filled($state)
                                    ? Hash::make($state)
                                    : null
                            )
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),

                    ])
                    ->columns(2),

            ]);
    }
}