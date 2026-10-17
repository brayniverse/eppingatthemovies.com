<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * An email address whose owner said a sign-in attempt was not them, so the site stops
 * emailing it about attempts until they sign up or sign in themselves.
 */
#[Fillable(['email'])]
class SignInSuppression extends Model
{
    public static function suppress(string $email): void
    {
        static::query()->firstOrCreate(['email' => Str::lower($email)]);
    }

    public static function lift(string $email): void
    {
        static::query()->where('email', Str::lower($email))->delete();
    }

    public static function isSuppressed(string $email): bool
    {
        return static::query()->where('email', Str::lower($email))->exists();
    }
}
