<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id_number')->label('Student ID'),
                TextEntry::make('name'),
                TextEntry::make('gender'),
                TextEntry::make('year_level'),
                TextEntry::make('course')->label('Courses')->badge(),
            ]);
    }
}
