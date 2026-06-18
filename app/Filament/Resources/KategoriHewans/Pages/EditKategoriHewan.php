<?php

namespace App\Filament\Resources\KategoriHewans\Pages;

use App\Filament\Resources\KategoriHewans\KategoriHewanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKategoriHewan extends EditRecord
{
    protected static string $resource = KategoriHewanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
