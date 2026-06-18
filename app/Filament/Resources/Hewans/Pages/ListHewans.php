<?php

namespace App\Filament\Resources\Hewans\Pages;

use App\Filament\Resources\Hewans\HewanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHewans extends ListRecords
{
    protected static string $resource = HewanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
