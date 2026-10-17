<?php

namespace App\Models;

use App\Concerns\HasPosition;
use App\Enums\VolunteerRoleIcon;
use Database\Factories\VolunteerRoleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role;

/**
 * A public-facing volunteering job, such as bar or front of house. It can optionally
 * grant a permission role to the people who take it on.
 */
#[Fillable(['title', 'icon', 'need', 'is_urgent', 'skills', 'commitment', 'blurb', 'role_id', 'is_visible', 'is_accepting_applications'])]
class VolunteerRole extends Model
{
    /** @use HasFactory<VolunteerRoleFactory> */
    use HasFactory, HasPosition;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'icon' => VolunteerRoleIcon::class,
            'is_urgent' => 'boolean',
            'skills' => 'array',
            'is_visible' => 'boolean',
            'is_accepting_applications' => 'boolean',
        ];
    }

    /**
     * Get the permission role given to people in this volunteer role.
     *
     * @return BelongsTo<Role, $this>
     */
    public function permissionRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
}
