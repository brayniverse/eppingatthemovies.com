<?php

namespace App\Actions\Eventbrite;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Screening;
use App\Models\User;
use App\Notifications\MemberAccountCreated;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class RecordEventbriteBooking
{
    /**
     * Store an Eventbrite order as a booking for the screening and make sure the buyer has an account.
     *
     * The buyer's account is created without a password and with the email verified, since
     * Eventbrite has already emailed them their tickets. They are welcomed by email only when
     * the booking is for a screening still to come, so a backfill of old orders sends nothing.
     *
     * Orders Eventbrite has not taken an email address for yet, such as abandoned checkouts, are skipped.
     *
     * @param  array<string, mixed>  $order  an Eventbrite order with its attendees expanded
     */
    public function __invoke(array $order, Screening $screening): ?Booking
    {
        if (blank($order['email'] ?? null)) {
            return null;
        }

        $validAttendees = collect($order['attendees'] ?? [])
            ->reject(fn (array $attendee) => ($attendee['cancelled'] ?? false) || ($attendee['refunded'] ?? false));

        $tickets = $validAttendees
            ->groupBy('ticket_class_name')
            ->map(fn ($attendees, string $ticketClassName) => ['name' => $ticketClassName, 'quantity' => $attendees->sum(fn (array $attendee) => $attendee['quantity'] ?? 1)])
            ->values();

        $ticketQuantity = (int) $tickets->sum('quantity');
        $email = Str::lower($order['email']);
        $name = $this->buyerName($order);

        $booking = Booking::updateOrCreate(['eventbrite_order_id' => (string) $order['id']], [
            'screening_id' => $screening->id,
            'email' => $email,
            'name' => $name,
            'status' => BookingStatus::forEventbriteOrder((string) ($order['status'] ?? ''), $ticketQuantity),
            'ticket_quantity' => $ticketQuantity,
            'tickets' => $tickets->all(),
            'placed_at' => Carbon::parse($order['created'] ?? now()),
        ]);

        $this->ensureMember($email, $name, $booking, $screening);

        return $booking;
    }

    private function ensureMember(string $email, string $name, Booking $booking, Screening $screening): void
    {
        if (User::where('email', $email)->exists()) {
            return;
        }

        $member = (new User)->forceFill([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => now(),
        ]);
        $member->save();

        if ($booking->status === BookingStatus::Confirmed && $screening->starts_at?->isFuture()) {
            $member->notify(new MemberAccountCreated);
        }
    }

    /**
     * @param  array<string, mixed>  $order
     */
    private function buyerName(array $order): string
    {
        $name = $order['name'] ?? trim(($order['first_name'] ?? '').' '.($order['last_name'] ?? ''));

        return filled($name) ? $name : Str::before($order['email'], '@');
    }
}
