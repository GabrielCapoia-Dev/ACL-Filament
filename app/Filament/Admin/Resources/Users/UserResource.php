<?php

namespace App\Filament\Admin\Resources\Users;

use App\Filament\Admin\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Services\UserService as Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Users;

    protected static ?string $recordTitleAttribute = 'Usuários';

    public static function getNavigationBadge(): ?string
    {
        return app(Service::class)->badgeNavegacaoParaNovosUsuarios(Auth::user());
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Novos Usuários';
    }


    public static function form(Schema $schema): Schema
    {
        return app(Service::class)->form($schema);
    }

    /** TABLE delega à service */
    public static function table(Table $table): Table
    {
        return app(Service::class)->configurarTabela($table, Auth::user());
    }

    /** Mantém sua sincronização antes da query base */
    protected function getTableQuery()
    {
        if ($admin = Auth::user()) {
            app(Service::class)->sincronizarIgnoradosParaAdmin($admin);
        }
        return parent::getTableQuery();
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return app(Service::class)->listarUsuariosQuery(
            parent::getEloquentQuery(),
            Auth::user()
        );
    }
}
