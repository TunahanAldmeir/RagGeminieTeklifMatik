<?php

namespace App\Filament\Resources\Rfps\Pages;

use App\Filament\Resources\Rfps\RfpResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRfps extends ListRecords
{
    protected static string $resource = RfpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
