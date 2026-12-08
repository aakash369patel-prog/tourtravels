<?php

namespace App\Services\WhatsApp;

use App\Models\BookingInquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WhatsAppNotifier
{
    public function isConfigured(): bool
    {
        if (! config('booking_notifications.whatsapp.enabled', false)) {
            return false;
        }

        $driver = config('booking_notifications.whatsapp.driver', 'twilio');

        if ($driver === 'meta') {
            return (string) config('booking_notifications.whatsapp.meta.token') !== ''
                && (string) config('booking_notifications.whatsapp.meta.phone_number_id') !== '';
        }

        return (string) config('booking_notifications.whatsapp.twilio.account_sid') !== ''
            && (string) config('booking_notifications.whatsapp.twilio.auth_token') !== ''
            && (string) config('booking_notifications.whatsapp.twilio.from') !== '';
    }

    public function adminRecipientPhone(): ?string
    {
        $configured = config('booking_notifications.whatsapp.admin_phone');
        if (is_string($configured) && trim($configured) !== '') {
            return $this->normalizePhone($configured);
        }

        return $this->normalizePhone(SiteSetting::getValue('tour_phone', '+91 7876468424'));
    }

    public function formatAdminMessage(BookingInquiry $inquiry): string
    {
        $type = $inquiry->inquiry_type === 'train' ? 'Train enquiry' : 'Tour enquiry';
        $package = $inquiry->tourPackage?->title;

        $lines = [
            "*New {$type}* — ".config('app.name'),
            'Name: '.$inquiry->name,
            'Phone: '.$inquiry->phone,
            'Email: '.$inquiry->email,
            'Travelers: '.$inquiry->travelers_count,
        ];

        if ($inquiry->travel_date) {
            $lines[] = 'Travel date: '.$inquiry->travel_date->format('d M Y');
        }

        if ($package) {
            $lines[] = 'Package: '.$package;
        }

        if ($inquiry->inquiry_type === 'train') {
            $lines[] = 'Route: '.trim(($inquiry->from_station ?? '').' → '.($inquiry->to_station ?? ''));
            if ($inquiry->train_class) {
                $lines[] = 'Class: '.$inquiry->train_class;
            }
        }

        if ($inquiry->message) {
            $lines[] = 'Message: '.Str::limit($inquiry->message, 400);
        }

        $lines[] = 'Inquiry #'.$inquiry->id;

        return implode("\n", $lines);
    }

    public function formatCustomerMessage(BookingInquiry $inquiry): string
    {
        $phone = SiteSetting::getValue('tour_phone', '+91 7876468424');
        $hours = SiteSetting::getValue('business_hours', '10 AM - 07 PM');

        $lines = [
            'Thank you, '.$inquiry->name.'!',
            '',
            'We received your '.($inquiry->inquiry_type === 'train' ? 'train booking request' : 'tour enquiry').' at '.config('app.name').'.',
            'Our team will contact you shortly.',
            '',
            'Reference: #'.$inquiry->id,
            'Call us: '.$phone,
            'Hours: '.$hours,
        ];

        return implode("\n", $lines);
    }

    public function send(string $toE164, string $body): void
    {
        $driver = config('booking_notifications.whatsapp.driver', 'twilio');

        if ($driver === 'meta') {
            $this->sendViaMeta($toE164, $body);

            return;
        }

        $this->sendViaTwilio($toE164, $body);
    }

    public function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 10) {
            $digits = '91'.$digits;
        }

        if (strlen($digits) < 11) {
            return null;
        }

        return '+'.$digits;
    }

    private function sendViaTwilio(string $toE164, string $body): void
    {
        $sid = config('booking_notifications.whatsapp.twilio.account_sid');
        $token = config('booking_notifications.whatsapp.twilio.auth_token');
        $from = config('booking_notifications.whatsapp.twilio.from');

        $to = Str::startsWith($toE164, 'whatsapp:') ? $toE164 : 'whatsapp:'.$toE164;

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => $from,
                'To' => $to,
                'Body' => $body,
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Twilio WhatsApp API error: '.$response->body());
        }
    }

    private function sendViaMeta(string $toE164, string $body): void
    {
        $token = config('booking_notifications.whatsapp.meta.token');
        $phoneNumberId = config('booking_notifications.whatsapp.meta.phone_number_id');
        $digits = ltrim($toE164, '+');

        $response = Http::withToken($token)
            ->post("https://graph.facebook.com/v21.0/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $digits,
                'type' => 'text',
                'text' => ['body' => $body],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Meta WhatsApp API error: '.$response->body());
        }
    }
}