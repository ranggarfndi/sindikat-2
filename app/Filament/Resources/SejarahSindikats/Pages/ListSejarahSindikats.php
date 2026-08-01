<?php

namespace App\Filament\Resources\SejarahSindikats\Pages;

use App\Filament\Resources\SejarahSindikats\SejarahSindikatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSejarahSindikats extends ListRecords
{
    protected static string $resource = SejarahSindikatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
