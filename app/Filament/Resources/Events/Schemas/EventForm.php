<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                Select::make('club_id')->relationship('club', 'name')->searchable()->required(),
                TextInput::make('venue')->required()->maxLength(255),
                DateTimePicker::make('starts_at')->required()->seconds(false),
                TextInput::make('capacity')->required()->integer()->minValue(1)->maxValue(100000),
                Textarea::make('description')->maxLength(2000)->columnSpanFull(),
            ]);
    }
}
