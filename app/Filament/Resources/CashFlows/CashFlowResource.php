<?php

namespace App\Filament\Resources\CashFlows;

use App\Filament\Resources\CashFlows\Pages\CreateCashFlow;
use App\Filament\Resources\CashFlows\Pages\EditCashFlow;
use App\Filament\Resources\CashFlows\Pages\ListCashFlows;
use App\Filament\Resources\CashFlows\Pages\ViewCashFlow;
use App\Filament\Resources\CashFlows\Schemas\CashFlowForm;
use App\Filament\Resources\CashFlows\Schemas\CashFlowInfolist;
use App\Filament\Resources\CashFlows\Tables\CashFlowsTable;
use App\Models\CashFlow;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CashFlowResource extends Resource
{
    protected static ?string $model = CashFlow::class;

    protected static ?string $navigationLabel = 'Fluxo de Caixa';

    protected static ?string $modelLabel = 'Fluxo de Caixa';

    protected static ?string $pluralModelLabel = 'Fluxo de Caixa';

    protected static string|\UnitEnum|null $navigationGroup = 'Financeiro';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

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
        return CashFlowForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CashFlowInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CashFlowsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCashFlows::route('/'),
            'create' => CreateCashFlow::route('/create'),
            'view' => ViewCashFlow::route('/{record}'),
            'edit' => EditCashFlow::route('/{record}/edit'),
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