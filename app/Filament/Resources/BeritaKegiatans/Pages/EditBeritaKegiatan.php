<?php

namespace App\Filament\Resources\BeritaKegiatans\Pages;

use App\Filament\Resources\BeritaKegiatans\BeritaKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBeritaKegiatan extends EditRecord
{
    protected static string $resource = BeritaKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
