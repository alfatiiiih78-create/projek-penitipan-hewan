<?php

namespace App\Filament\Resources\Hewans\Pages;

use App\Filament\Resources\Hewans\HewanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHewan extends EditRecord
{
    protected static string $resource = HewanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
