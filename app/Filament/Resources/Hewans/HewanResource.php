<?php

namespace App\Filament\Resources\Hewans;

use App\Filament\Resources\Hewans\Pages\CreateHewan;
use App\Filament\Resources\Hewans\Pages\EditHewan;
use App\Filament\Resources\Hewans\Pages\ListHewans;
use App\Filament\Resources\Hewans\Schemas\HewanForm;
use App\Filament\Resources\Hewans\Tables\HewansTable;
use App\Models\Hewan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HewanResource extends Resource
{
    protected static ?string $model = Hewan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_hewan';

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
        return HewanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HewansTable::configure($table);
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
            'index' => ListHewans::route('/'), // Sudah diperbaiki
            'create' => CreateHewan::route('/create'),
            'edit' => EditHewan::route('/{record}/edit'),
        ];
    }
}