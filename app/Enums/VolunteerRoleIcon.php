<?php

namespace App\Enums;

enum VolunteerRoleIcon: string
{
    case Projector = 'projector';
    case Wine = 'wine';
    case Megaphone = 'megaphone';
    case DoorOpen = 'door-open';
    case Film = 'film';
    case Landmark = 'landmark';

    /**
     * Get the human-readable name of the icon.
     */
    public function label(): string
    {
        return match ($this) {
            self::Projector => 'Projector',
            self::Wine => 'Wine glass',
            self::Megaphone => 'Megaphone',
            self::DoorOpen => 'Open door',
            self::Film => 'Film',
            self::Landmark => 'Building',
        };
    }
}
