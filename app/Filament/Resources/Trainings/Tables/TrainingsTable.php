<?php

namespace App\Filament\Resources\Trainings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrainingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_training')->searchable()->sortable(),
                TextColumn::make('jenisTraining.nama_jenis')->label('Jenis Training')->searchable()->sortable(),
                TextColumn::make('penyelenggara')->searchable(),
                TextColumn::make('tanggal_training')->label('Tanggal')->date(),
                TextColumn::make('lokasi')->searchable(),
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