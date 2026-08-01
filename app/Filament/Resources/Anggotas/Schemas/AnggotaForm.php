<?php

namespace App\Filament\Resources\Anggotas\Schemas;

use Filament\Schemas\Schema;

class AnggotaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\TextInput::make('nama_lengkap')
            ->required()
            ->maxLength(255),
        \Filament\Forms\Components\TextInput::make('jabatan')
            ->required()
            ->maxLength(255),
        \Filament\Forms\Components\Select::make('keahlian')
            ->options([
                'SIBER' => 'SIBER',
                'INFOHLATA' => 'INFOHLATA',
                'PENERANGAN' => 'PENERANGAN',
            ])
            ->required(),
        \Filament\Forms\Components\FileUpload::make('foto_profil')
            ->image()
            ->disk('public')
            ->directory('profil_anggota')
            ->columnSpanFull(),
        \Filament\Forms\Components\Textarea::make('peran_website')
            ->maxLength(65535)
            ->columnSpanFull(),
            ]);
    }
}
