<?php

namespace App\Enums;

enum Permission: string
{
    case ProgrammeView = 'programme.view';
    case ProgrammeEdit = 'programme.edit';
    case ProgrammePublish = 'programme.publish';
    case UsersView = 'users.view';
    case UsersManage = 'users.manage';
    case RolesManage = 'roles.manage';
    case VenuesManage = 'venues.manage';

    /**
     * Get the human-readable description of the permission.
     */
    public function label(): string
    {
        return match ($this) {
            self::ProgrammeView => 'View the programme, including drafts',
            self::ProgrammeEdit => 'Create, edit and submit draft screenings',
            self::ProgrammePublish => 'Approve, reject, unpublish and cancel screenings',
            self::UsersView => 'View users and their contact details',
            self::UsersManage => 'Create, edit and delete users, and assign roles',
            self::RolesManage => 'Create, edit and delete roles',
            self::VenuesManage => 'Create, edit and archive venues',
        };
    }
}
