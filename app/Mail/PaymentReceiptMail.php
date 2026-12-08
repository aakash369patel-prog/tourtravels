<?php

namespace App\Mail;

use App\Models\PackagePayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PackagePayment $payment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment receipt '.$this->payment->receipt_number.' — '.config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-receipt');
    }
}