<?php

namespace App\Filament\Resources\Clubs\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClubsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('category')->badge()->searchable(),
                TextColumn::make('founded_on')->date()->sortable(),
                IconColumn::make('is_active')->label('Active')->boolean(),
                TextColumn::make('events_count')->label('Events')->counts('events')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
