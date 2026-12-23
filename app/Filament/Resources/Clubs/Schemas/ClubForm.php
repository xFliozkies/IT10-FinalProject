<?php

namespace App\Filament\Resources\Clubs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClubForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255)->unique(ignoreRecord: true),
                Select::make('category')->options([
                    'Academic' => 'Academic',
                    'Arts' => 'Arts',
                    'Recreation' => 'Recreation',
                    'Service' => 'Service',
                    'Sports' => 'Sports',
                ])->required(),
                DatePicker::make('founded_on'),
                Toggle::make('is_active')->label('Active')->default(true),
                Textarea::make('description')->maxLength(2000)->columnSpanFull(),
            ]);
    }
}
