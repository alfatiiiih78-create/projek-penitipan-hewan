<?php

namespace App\Filament\Resources\KategoriHewans;

use App\Filament\Resources\KategoriHewans\Pages\CreateKategoriHewan;
use App\Filament\Resources\KategoriHewans\Pages\EditKategoriHewan;
use App\Filament\Resources\KategoriHewans\Pages\ListKategoriHewans;
use App\Filament\Resources\KategoriHewans\Schemas\KategoriHewanForm;
use App\Filament\Resources\KategoriHewans\Tables\KategoriHewansTable;
use App\Models\KategoriHewan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KategoriHewanResource extends Resource
{
    protected static ?string $model = KategoriHewan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_kategori';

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
        return KategoriHewanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriHewansTable::configure($table);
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
            'index' => ListKategoriHewans::route('/'),
            'create' => CreateKategoriHewan::route('/create'),
            'edit' => EditKategoriHewan::route('/{record}/edit'),
        ];
    }
}