<?php

namespace App\Http\Requests\Admin;

use App\Enums\VolunteerRoleIcon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class VolunteerRoleRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', Rule::enum(VolunteerRoleIcon::class)],
            'need' => ['nullable', 'string', 'max:100'],
            'is_urgent' => ['boolean'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'commitment' => ['nullable', 'string', 'max:255'],
            'blurb' => ['nullable', 'string', 'max:1000'],
            'role_id' => ['nullable', 'integer', Rule::exists(Role::class, 'id')],
            'is_visible' => ['boolean'],
            'is_accepting_applications' => ['boolean'],
        ];
    }

    /**
     * Get the validated data as volunteer role attributes, with skills split one per line.
     *
     * @return array<string, mixed>
     */
    public function volunteerRoleAttributes(): array
    {
        $validated = $this->validated();

        return [
            ...$validated,
            'is_urgent' => $this->boolean('is_urgent'),
            'is_visible' => $this->boolean('is_visible'),
            'is_accepting_applications' => $this->boolean('is_accepting_applications'),
            'skills' => collect(preg_split('/\R/', $validated['skills'] ?? ''))
                ->map(fn (string $skill) => trim($skill))
                ->filter()
                ->values()
                ->all(),
        ];
    }
}
