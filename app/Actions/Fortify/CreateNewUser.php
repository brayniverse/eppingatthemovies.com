<?php

namespace App\Actions\Fortify;

use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class CreateNewUser
{
    use ProfileValidationRules;

    /**
     * Validate and create a newly registered user, who has no password until they choose one.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, $this->profileRules(), [
            'email.unique' => 'An account with this email already exists. Sign in instead.',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
        ]);
    }
}
