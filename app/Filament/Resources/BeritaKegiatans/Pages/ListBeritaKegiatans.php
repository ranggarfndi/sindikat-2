<?php

namespace App\Filament\Resources\BeritaKegiatans\Pages;

use App\Filament\Resources\BeritaKegiatans\BeritaKegiatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBeritaKegiatans extends ListRecords
{
    protected static string $resource = BeritaKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
