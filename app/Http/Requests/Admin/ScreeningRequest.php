<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishingStatus;
use App\Models\Screening;
use App\Models\Venue;
use App\Services\EventbriteService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            'doors_open_minutes_before' => ['nullable', 'integer', 'min:0', 'max:240'],
            'venue_id' => [
                $requiredOnceSubmitted,
                'nullable',
                Rule::exists(Venue::class, 'id')->where(fn (Builder $query) => $query
                    ->whereNull('deleted_at')
                    ->when($screening?->venue_id, fn (Builder $query, int $currentVenueId) => $query->orWhere('id', $currentVenueId))),
            ],
            'adult_price' => [$requiredOnceSubmitted, 'nullable', 'decimal:0,2', 'min:0', 'max:1000'],
            'child_price' => ['nullable', 'decimal:0,2', 'min:0.01', 'max:1000'],
            'price_note' => ['nullable', 'string', 'max:100'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'visible_after' => ['nullable', 'date'],
            'director' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1888', 'max:2100'],
            'runtime' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'certificate' => ['nullable', 'string', 'max:10'],
            'synopsis' => ['nullable', 'string', 'max:5000'],
            'cast' => ['nullable', 'string', 'max:1000'],
            'accompaniment' => ['nullable', 'string', 'max:255'],
            'poster_url' => ['nullable', 'url', 'max:500'],
            'backdrop_url' => ['nullable', 'url', 'max:500'],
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
            'child_price.min' => 'Leave the child price blank if there are no child tickets.',
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $screening = $this->route('screening');

                if (! $screening instanceof Screening || $screening->eventbrite_event_id === null || $validator->errors()->isNotEmpty() || ! EventbriteService::isConfigured()) {
                    return;
                }

                $capacity = filled($this->input('capacity'))
                    ? (int) $this->input('capacity')
                    : Venue::withTrashed()->find($this->input('venue_id'))?->capacity;

                if ($capacity === null || $capacity === $screening->ticket_capacity) {
                    return;
                }

                try {
                    $ticketsSold = app(EventbriteService::class)->ticketsSold($screening->eventbrite_event_id);
                } catch (RequestException) {
                    return;
                }

                if ($capacity < $ticketsSold) {
                    $validator->errors()->add('capacity', "{$ticketsSold} tickets have already been sold, so the capacity can't be lower than that.");
                }
            },
        ];
    }

    /**
     * Get the validated data as screening attributes: times converted from the display
     * timezone to UTC, prices from pounds to pence, cast split into a list, and doors
     * opening 30 minutes before the film unless given.
     *
     * @return array<string, mixed>
     */
    public function screeningAttributes(): array
    {
        $validated = $this->validated();

        return [
            ...$validated,
            'starts_at' => $this->toUtc($validated['starts_at'] ?? null),
            'doors_open_minutes_before' => $validated['doors_open_minutes_before'] ?? 30,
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
