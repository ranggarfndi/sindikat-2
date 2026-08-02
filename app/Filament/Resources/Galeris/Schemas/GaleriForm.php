<?php

namespace App\Filament\Resources\Galeris\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('gambar')
                    ->multiple()
                    ->disk('public')
                    ->directory('galeri-images')
                    ->image()
                    ->automaticallyResizeImagesMode('cover')
                    ->automaticallyResizeImagesToWidth(1280)
                    ->maxSize(51200)
                    ->required(),
                Textarea::make('deskripsi')
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);
    }
}