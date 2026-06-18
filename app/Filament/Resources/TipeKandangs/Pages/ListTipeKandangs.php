<?php

namespace App\Filament\Resources\TipeKandangs\Pages;

use App\Filament\Resources\TipeKandangs\TipeKandangResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTipeKandangs extends ListRecords
{
    protected static string $resource = TipeKandangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
