<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Setting;
use App\Models\Booking;
class TripEndEmail extends Mailable
{
    use Queueable, SerializesModels;

    use Queueable, SerializesModels;

    public $data, $user, $setting, $title, $booking;
    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->title = "Trip Start OTP";
        $this->data = $data;
        $this->booking = Booking::find($this->data['id']);
        $this->setting = Setting::find(1);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Trip End Email',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.trip_end_email',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
