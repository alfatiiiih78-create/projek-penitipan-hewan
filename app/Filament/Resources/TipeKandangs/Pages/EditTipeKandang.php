<?php

namespace App\Filament\Resources\TipeKandangs\Pages;

use App\Filament\Resources\TipeKandangs\TipeKandangResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTipeKandang extends EditRecord
{
    protected static string $resource = TipeKandangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
