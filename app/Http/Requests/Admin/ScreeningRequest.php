<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Models\Venue;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ScreeningRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * Drafts only need a title; anything already submitted must stay complete.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $screening = $this->route('screening');
        $requiredOnceSubmitted = Rule::requiredIf(fn () => $screening instanceof Screening && $screening->status !== PublishingStatus::Draft);

        return [
            'title' => ['required', 'string', 'max:255'],
            'tmdb_id' => ['nullable', 'integer'],
            'imdb_id' => ['nullable', 'string', 'max:20'],
            'starts_at' => [$requiredOnceSubmitted, 'nullable', 'date'],
            'venue_id' => [
                $requiredOnceSubmitted,
                'nullable',
                Rule::exists(Venue::class, 'id')->where(fn (Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->when($screening?->venue_id, fn (Builder $query, int $currentVenueId) => $query->orWhere('id', $currentVenueId))),
            ],
            'adult_price' => [$requiredOnceSubmitted, 'nullable', 'decimal:0,2', 'min:0', 'max:1000'],
            'child_price' => ['nullable', 'decimal:0,2', 'min:0', 'max:1000'],
            'visible_after' => ['nullable', 'date'],
            'director' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1888', 'max:2100'],
            'runtime' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'certificate' => ['nullable', 'string', 'max:10'],
            'synopsis' => ['nullable', 'string', 'max:5000'],
            'cast' => ['nullable', 'string', 'max:1000'],
            'poster_url' => ['nullable', 'url', 'max:500'],
            'backdrop_url' => ['nullable', 'url', 'max:500'],
            'eventbrite_url' => ['nullable', 'url', 'max:500'],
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
            'venue_id.exists' => 'Choose an active venue.',
        ];
    }

    /**
     * Get the validated data as screening attributes: times converted from the display
     * timezone to UTC, prices from pounds to pence, and cast split into a list.
     *
     * @return array<string, mixed>
     */
    public function screeningAttributes(): array
    {
        $validated = $this->validated();

        return [
            ...$validated,
            'starts_at' => $this->toUtc($validated['starts_at'] ?? null),
            'visible_after' => $this->toUtc($validated['visible_after'] ?? null),
            'adult_price' => $this->toPence($validated['adult_price'] ?? null),
            'child_price' => $this->toPence($validated['child_price'] ?? null),
            'cast' => filled($validated['cast'] ?? null)
                ? collect(explode(',', $validated['cast']))->map(fn (string $name) => trim($name))->filter()->values()->all()
                : null,
        ];
    }

    private function toUtc(?string $localTime): ?Carbon
    {
        return $localTime === null ? null : Carbon::parse($localTime, config('app.display_timezone'))->utc();
    }

    private function toPence(int|float|string|null $pounds): ?int
    {
        return $pounds === null ? null : (int) round((float) $pounds * 100);
    }
}
