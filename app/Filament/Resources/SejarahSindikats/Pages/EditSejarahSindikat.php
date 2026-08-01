<?php

namespace App\Filament\Resources\SejarahSindikats\Pages;

use App\Filament\Resources\SejarahSindikats\SejarahSindikatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSejarahSindikat extends EditRecord
{
    protected static string $resource = SejarahSindikatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
