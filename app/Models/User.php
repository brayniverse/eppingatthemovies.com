<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Permission;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'invited_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Store email addresses in lowercase so they match bookings and sign-in attempts however they were typed.
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (string $value) => Str::lower($value));
    }

    /**
     * Determine whether the user has chosen a password, rather than signing in only with emailed links.
     */
    public function hasPassword(): bool
    {
        return $this->password !== null;
    }

    /**
     * Get the bookings made with the user's email address.
     *
     * Only show these once the email address is verified, so nobody can see another person's
     * bookings by signing up with their address.
     *
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'email', 'email');
    }

    /**
     * Limit to users holding the permission directly or through a role.
     *
     * Unlike Spatie's `permission` scope, this does not throw when the permission has not been created yet.
     */
    public function scopeHoldingPermission(Builder $query, Permission $permission): void
    {
        $matchesPermission = fn (Builder $query) => $query->where('name', $permission->value);

        $query->where(fn (Builder $query) => $query
            ->whereHas('roles.permissions', $matchesPermission)
            ->orWhereHas('permissions', $matchesPermission));
    }

    /**
     * Get the volunteer roles the user has taken on.
     *
     * @return BelongsToMany<VolunteerRole, $this>
     */
    public function volunteerRoles(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerRole::class)->withTimestamps();
    }
}
