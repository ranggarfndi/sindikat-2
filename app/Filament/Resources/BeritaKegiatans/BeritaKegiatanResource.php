<?php

namespace App\Filament\Resources\BeritaKegiatans;

use App\Filament\Resources\BeritaKegiatans\Pages\CreateBeritaKegiatan;
use App\Filament\Resources\BeritaKegiatans\Pages\EditBeritaKegiatan;
use App\Filament\Resources\BeritaKegiatans\Pages\ListBeritaKegiatans;
use App\Filament\Resources\BeritaKegiatans\Schemas\BeritaKegiatanForm;
use App\Filament\Resources\BeritaKegiatans\Tables\BeritaKegiatansTable;
use App\Models\BeritaKegiatan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BeritaKegiatanResource extends Resource
{
    protected static ?string $model = BeritaKegiatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'judul_berita';

    public static function form(Schema $schema): Schema
    {
        return BeritaKegiatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BeritaKegiatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBeritaKegiatans::route('/'),
            'create' => CreateBeritaKegiatan::route('/create'),
            'edit' => EditBeritaKegiatan::route('/{record}/edit'),
        ];
    }
}
