<?php

namespace App\Http\Controllers\Api;

use App\Enums\PublishingStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\MarketingScreeningResource;
use App\Models\Screening;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MarketingScreeningController extends Controller
{
    /**
     * List the upcoming screenings that may need promoting, drafts included and cancelled ones left out.
     */
    public function index(): AnonymousResourceCollection
    {
        return MarketingScreeningResource::collection(
            Screening::with('venue')->upcoming()->where('status', '!=', PublishingStatus::Cancelled)->get()
        );
    }

    /**
     * Show a screening in any status by its slug or, since drafts have no slug yet, its ID.
     *
     * A slug is tried first so a film titled with a number, such as 1917, is found by its slug.
     */
    public function show(string $screening): MarketingScreeningResource
    {
        $found = Screening::with('venue')->where('slug', $screening)->first()
            ?? (ctype_digit($screening) ? Screening::with('venue')->find((int) $screening) : null);

        abort_if($found === null, 404);

        return new MarketingScreeningResource($found);
    }
}
