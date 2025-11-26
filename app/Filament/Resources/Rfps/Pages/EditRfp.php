<?php

namespace App\Filament\Resources\Rfps\Pages;

use App\Filament\Resources\Rfps\RfpResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRfp extends EditRecord
{
    protected static string $resource = RfpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
