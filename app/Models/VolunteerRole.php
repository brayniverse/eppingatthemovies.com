<?php

namespace App\Models;

use App\Concerns\HasPosition;
use App\Enums\VolunteerRoleIcon;
use Database\Factories\VolunteerRoleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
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

    /**
     * Get the people who have taken on this volunteer role.
     *
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * @return HasMany<VolunteerApplication, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(VolunteerApplication::class);
    }

    /**
     * Limit to roles shown on the website that are taking applications.
     */
    public function scopeAcceptingApplications(Builder $query): void
    {
        $query->where('is_visible', true)->where('is_accepting_applications', true);
    }
}
