<?php

namespace App\Filament\Resources\Hewans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HewansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kategori_hewan_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tipe_kandang_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nama_hewan')
                    ->searchable(),
                TextColumn::make('jenis_hewan')
                    ->searchable(),
                TextColumn::make('ras')
                    ->searchable(),
                TextColumn::make('umur')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('alamat_pemilik')
                    ->searchable(),
                TextColumn::make('hp_pemilik')
                    ->searchable(),
                TextColumn::make('foto')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
