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
    case PostsView = 'posts.view';
    case PostsEdit = 'posts.edit';
    case PostsPublish = 'posts.publish';
    case ContentManage = 'content.manage';
    case VolunteersManage = 'volunteers.manage';
    case SponsorEnquiriesManage = 'sponsor-enquiries.manage';
    case NewsletterManage = 'newsletter.manage';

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
            self::PostsView => 'View news posts, including drafts',
            self::PostsEdit => 'Create, edit and submit draft news posts',
            self::PostsPublish => 'Approve, reject and unpublish news posts',
            self::ContentManage => 'Edit the volunteer roles and sponsors shown on the website',
            self::VolunteersManage => 'Review volunteer applications and manage who is in each volunteer role',
            self::SponsorEnquiriesManage => 'Review sponsorship enquiries and the contact details in them',
            self::NewsletterManage => 'Sync newsletter editions from Mailchimp and hide them from the public archive',
        };
    }
}
