<?php

namespace App\Filament\Resources\TipeKandangs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TipeKandangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_tipe')
                    ->required(),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
            ]);
    }
}
