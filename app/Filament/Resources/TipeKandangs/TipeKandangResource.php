<?php

namespace App\Filament\Resources\TipeKandangs;

use App\Filament\Resources\TipeKandangs\Pages\CreateTipeKandang;
use App\Filament\Resources\TipeKandangs\Pages\EditTipeKandang;
use App\Filament\Resources\TipeKandangs\Pages\ListTipeKandangs;
use App\Filament\Resources\TipeKandangs\Schemas\TipeKandangForm;
use App\Filament\Resources\TipeKandangs\Tables\TipeKandangsTable;
use App\Models\TipeKandang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TipeKandangResource extends Resource
{
    protected static ?string $model = TipeKandang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_tipe';

    // --- PROTEKSI RBAC (Hanya Admin) ---
    
    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('admin');
    }

    // ------------------------------------

    public static function form(Schema $schema): Schema
    {
        return TipeKandangForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TipeKandangsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTipeKandangs::route('/'),
            'create' => CreateTipeKandang::route('/create'),
            'edit' => EditTipeKandang::route('/{record}/edit'),
        ];
    }
}