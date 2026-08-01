<?php

namespace App\Filament\Resources\SejarahSindikats;

use App\Filament\Resources\SejarahSindikats\Pages\CreateSejarahSindikat;
use App\Filament\Resources\SejarahSindikats\Pages\EditSejarahSindikat;
use App\Filament\Resources\SejarahSindikats\Pages\ListSejarahSindikats;
use App\Filament\Resources\SejarahSindikats\Schemas\SejarahSindikatForm;
use App\Filament\Resources\SejarahSindikats\Tables\SejarahSindikatsTable;
use App\Models\SejarahSindikat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SejarahSindikatResource extends Resource
{
    protected static ?string $model = SejarahSindikat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Schema $schema): Schema
    {
        return SejarahSindikatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SejarahSindikatsTable::configure($table);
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
            'index' => ListSejarahSindikats::route('/'),
            'create' => CreateSejarahSindikat::route('/create'),
            'edit' => EditSejarahSindikat::route('/{record}/edit'),
        ];
    }
}
