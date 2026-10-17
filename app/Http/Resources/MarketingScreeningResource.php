<?php

namespace App\Http\Resources;

use App\Http\Controllers\FilmController;
use App\Models\Screening;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A screening as the Remotion marketing templates use it: dates, times and prices already
 * written out for display, and null for anything a draft does not have yet.
 *
 * @mixin Screening
 */
class MarketingScreeningResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $timezone = config('app.display_timezone');
        $startsAt = $this->starts_at?->copy()->setTimezone($timezone);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'status' => $this->status,
            'title' => $this->title,
            'director' => $this->director,
            'year' => $this->year,
            'runtime' => $this->runtime,
            'certificate' => $this->certificate,
            'synopsis' => $this->synopsis,
            'cast' => $this->cast ?? [],
            'accompaniment' => $this->accompaniment,
            'dateLong' => $startsAt?->format('l j F'),
            'dateShort' => $startsAt === null ? null : [
                'day' => $startsAt->format('D'),
                'num' => $startsAt->format('j'),
                'mon' => $startsAt->format('M'),
            ],
            'doorsTime' => $this->doors_open_at?->setTimezone($timezone)->format('g:ia'),
            'filmTime' => $startsAt?->format('g:ia'),
            'venue' => $this->venue?->name,
            'address' => $this->venue?->address === null ? null : implode(', ', array_filter(array_map('trim', explode("\n", $this->venue->address)))),
            'price' => $this->price(),
            'priceNote' => $this->display_price_note,
            'posterUrl' => $this->poster_url,
            'backdropUrl' => $this->backdrop_url,
            'eventbriteUrl' => $this->eventbrite_url,
            'filmUrl' => $this->isPublic() && $this->slug !== null ? route('films.show', $this->slug) : null,
        ];
    }

    /**
     * Write out the prices as promos show them: "£7", or "£7 · £5 child" when there are child tickets.
     */
    private function price(): ?string
    {
        if ($this->adult_price === null) {
            return null;
        }

        $adult = FilmController::formatPrice($this->adult_price);

        return $this->child_price === null ? $adult : $adult.' · '.FilmController::formatPrice($this->child_price).' child';
    }
}
