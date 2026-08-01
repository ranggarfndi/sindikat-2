<?php

namespace App\Filament\Resources\SejarahSindikats\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;

class SejarahSindikatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                FileUpload::make('foto_dokumentasi')
                    ->image()
                    ->disk('public')
                    ->directory('sejarah')
                    ->columnSpanFull(),
                
                RichEditor::make('konten_sejarah')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}