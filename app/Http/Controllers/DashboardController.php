<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the signed-in member's bookings, upcoming screenings first and then past ones.
     *
     * Bookings are hidden until the email address is verified, since they are matched on it.
     */
    public function __invoke(Request $request): Response
    {
        $emailVerified = $request->user()->hasVerifiedEmail();

        $bookings = $emailVerified
            ? $request->user()->bookings()->with('screening.venue')->get()->sortBy('screening.starts_at')
            : collect();

        [$upcoming, $past] = $bookings->partition(fn (Booking $booking) => $booking->screening->starts_at?->isFuture());

        return Inertia::render('dashboard', [
            'emailVerified' => $emailVerified,
            'upcomingBookings' => $upcoming->map(fn (Booking $booking) => $this->summary($booking))->values(),
            'pastBookings' => $past->reverse()->map(fn (Booking $booking) => $this->summary($booking))->values(),
        ]);
    }

    /**
     * @return array{id: int, order_number: string, title: string, starts_at: string|null, venue: string|null, status: string, status_label: string, ticket_quantity: int, tickets: list<array{name: string, quantity: int}>, eventbrite_url: string|null}
     */
    private function summary(Booking $booking): array
    {
        return [
            'id' => $booking->id,
            'order_number' => $booking->eventbrite_order_id,
            'title' => $booking->screening->publishingTitle(),
            'starts_at' => $booking->screening->starts_at?->setTimezone(config('app.display_timezone'))->format('l j F Y, g:ia'),
            'venue' => $booking->screening->venue?->name,
            'status' => $booking->status->value,
            'status_label' => $booking->status->label(),
            'ticket_quantity' => $booking->ticket_quantity,
            'tickets' => $booking->tickets,
            'eventbrite_url' => $booking->screening->eventbrite_url,
        ];
    }
}
