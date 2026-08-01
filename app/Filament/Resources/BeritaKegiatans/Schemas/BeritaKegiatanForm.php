<?php

namespace App\Filament\Resources\BeritaKegiatans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Str;

class BeritaKegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul_berita')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    // Hapus kata 'Set' di sini, cukup tulis $set
                    ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state))),
                
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                
                DatePicker::make('tanggal_kegiatan')
                    ->required(),
                
                Select::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Published' => 'Published',
                    ])
                    ->default('Published')
                    ->required(),
                
                FileUpload::make('gambar_cover')
                    ->image()
                    ->disk('public')
                    ->directory('berita_cover')
                    ->columnSpanFull(),
                
                RichEditor::make('konten')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}