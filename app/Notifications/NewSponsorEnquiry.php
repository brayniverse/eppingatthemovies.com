<?php

namespace App\Notifications;

use App\Models\SponsorEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSponsorEnquiry extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SponsorEnquiry $enquiry) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $from = $this->enquiry->organisation
            ? "{$this->enquiry->name} ({$this->enquiry->organisation})"
            : $this->enquiry->name;

        return (new MailMessage)
            ->subject("New sponsorship enquiry: {$from}")
            ->replyTo($this->enquiry->email, $this->enquiry->name)
            ->line("{$from} has asked about supporting Epping at the Movies.")
            ->action('Read the enquiry', route('admin.sponsor-enquiries.show', $this->enquiry));
    }
}
