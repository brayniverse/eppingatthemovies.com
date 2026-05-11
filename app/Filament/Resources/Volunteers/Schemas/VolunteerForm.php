<?php

namespace App\Filament\Resources\Volunteers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VolunteerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->tel()->nullable(),
            ]);
    }
}
