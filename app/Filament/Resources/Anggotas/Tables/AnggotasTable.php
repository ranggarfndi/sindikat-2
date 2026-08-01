<?php

namespace App\Filament\Resources\Anggotas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class AnggotasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\ImageColumn::make('foto_profil')
            ->circular(),
        \Filament\Tables\Columns\TextColumn::make('nama_lengkap')
            ->searchable()
            ->sortable()
            ->weight('bold'),
        \Filament\Tables\Columns\TextColumn::make('jabatan')
            ->searchable(),
        \Filament\Tables\Columns\TextColumn::make('keahlian')
            ->badge()
            ->color(fn (string $state): string => match ($state) {
                'SIBER' => 'info',
                'INFOHLATA' => 'warning',
                'PENERANGAN' => 'success',
                default => 'gray',
            }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
