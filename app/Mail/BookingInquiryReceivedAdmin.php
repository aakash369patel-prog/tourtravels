<?php

namespace App\Mail;

use App\Models\BookingInquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingInquiryReceivedAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public BookingInquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $type = match ($this->inquiry->inquiry_type) {
            'trip_wizard' => 'Custom trip',
            'transfer' => 'Transfer',
            'train' => 'Train',
            default => 'Tour',
        };

        return new Envelope(
            subject: "New {$type} enquiry #{$this->inquiry->id} — {$this->inquiry->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-inquiry-admin',
        );
    }
}