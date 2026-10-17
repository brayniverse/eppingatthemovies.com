<?php

namespace App\Http\Requests;

use App\Models\VolunteerRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VolunteerApplicationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * Signed-in volunteers apply as themselves, so their email is not asked for.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [Rule::excludeIf($this->user() !== null), 'required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['integer', Rule::exists(VolunteerRole::class, 'id')->where(fn (Builder $query) => $query
                ->where('is_visible', true)
                ->where('is_accepting_applications', true))],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'roles.required' => 'Choose at least one role.',
            'roles.*.exists' => 'One of the roles you chose is no longer taking applications.',
        ];
    }

    /**
     * Determine whether the hidden honeypot field was filled in, which only bots do.
     */
    public function isSpam(): bool
    {
        return filled($this->input('website'));
    }
}
