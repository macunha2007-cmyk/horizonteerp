<?php

namespace App\Filament\Resources\AccountPayables;

use App\Filament\Resources\AccountPayables\Pages\CreateAccountPayable;
use App\Filament\Resources\AccountPayables\Pages\EditAccountPayable;
use App\Filament\Resources\AccountPayables\Pages\ListAccountPayables;
use App\Filament\Resources\AccountPayables\Pages\ViewAccountPayable;
use App\Filament\Resources\AccountPayables\Schemas\AccountPayableForm;
use App\Filament\Resources\AccountPayables\Schemas\AccountPayableInfolist;
use App\Filament\Resources\AccountPayables\Tables\AccountPayablesTable;
use App\Models\AccountPayable;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AccountPayableResource extends Resource
{
    protected static ?string $model = AccountPayable::class;

    protected static ?string $navigationLabel = 'Contas a Pagar';

    protected static ?string $modelLabel = 'Conta a Pagar';

    protected static ?string $pluralModelLabel = 'Contas a Pagar';

    protected static string|\UnitEnum|null $navigationGroup = 'Financeiro';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $recordTitleAttribute = 'description';

    public static function shouldRegisterNavigation(): bool
    {
        $user = Filament::auth()->user();

        if (! $user || ! $user->company) {
            return false;
        }

        $hasModule = $user->company
            ->modules()
            ->where('slug', 'financeiro')
            ->exists();

        if (! $hasModule) {
            return false;
        }

        if ($user->is_master_admin) {
            return true;
        }

        return $user->hasRole('admin_empresa')
            || $user->hasRole('financeiro');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = Filament::auth()->user();

        if ($user?->is_master_admin) {
            return $query;
        }

        return $query->where('company_id', $user->company_id);
    }

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->is_master_admin) {
            return true;
        }

        return $user->hasRole('admin_empresa')
            || $user->hasRole('financeiro');
    }

    public static function form(Schema $schema): Schema
    {
        return AccountPayableForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AccountPayableInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AccountPayablesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAccountPayables::route('/'),
            'create' => CreateAccountPayable::route('/create'),
            'view' => ViewAccountPayable::route('/{record}'),
            'edit' => EditAccountPayable::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}