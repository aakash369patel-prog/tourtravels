<?php

namespace App\Mail;

use App\Models\PackagePayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceivedAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PackagePayment $payment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Advance payment received — '.$this->payment->receipt_number,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-received-admin');
    }
}