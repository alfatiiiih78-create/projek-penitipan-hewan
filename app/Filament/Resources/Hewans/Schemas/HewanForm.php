<?php

namespace App\Filament\Resources\Hewans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class HewanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('kategori_hewan_id')
                    ->required()
                    ->numeric(),
                TextInput::make('tipe_kandang_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nama_hewan')
                    ->required(),
                TextInput::make('jenis_hewan')
                    ->required(),
                TextInput::make('ras')
                    ->required(),
                TextInput::make('umur')
                    ->required()
                    ->numeric(),
                TextInput::make('alamat_pemilik')
                    ->default(null),
                TextInput::make('hp_pemilik')
                    ->default(null),
                TextInput::make('foto')
                    ->default(null),
            ]);
    }
}
