<?php

namespace App\Filament\Resources\KategoriHewans\Pages;

use App\Filament\Resources\KategoriHewans\KategoriHewanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKategoriHewans extends ListRecords
{
    protected static string $resource = KategoriHewanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
