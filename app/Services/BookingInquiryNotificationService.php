<?php

namespace App\Services;

use App\Mail\BookingInquiryReceivedAdmin;
use App\Mail\BookingInquiryReceivedCustomer;
use App\Models\BookingInquiry;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\WhatsApp\WhatsAppNotifier;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingInquiryNotificationService
{
    public function __construct(
        private readonly WhatsAppNotifier $whatsApp,
    ) {}

    public function send(BookingInquiry $inquiry): void
    {
        $inquiry->loadMissing(['tourPackage', 'agent']);

        $this->sendAdminEmail($inquiry);
        $this->sendCustomerEmail($inquiry);
        $this->sendWhatsAppNotifications($inquiry);
    }

    /**
     * @return list<string>
     */
    public function adminRecipientEmails(): array
    {
        $fromSetting = SiteSetting::getValue('booking_notify_email');
        if (is_string($fromSetting) && trim($fromSetting) !== '') {
            $emails = array_values(array_filter(array_map('trim', preg_split('/[\s,;]+/', $fromSetting) ?: [])));

            if ($emails !== []) {
                return $emails;
            }
        }

        $fromEnv = config('booking_notifications.admin_emails', []);
        if ($fromEnv !== []) {
            return $fromEnv;
        }

        $adminEmail = User::query()->where('is_admin', true)->value('email');

        return $adminEmail ? [$adminEmail] : [];
    }

    private function sendAdminEmail(BookingInquiry $inquiry): void
    {
        $recipients = $this->adminRecipientEmails();
        if ($recipients === []) {
            Log::warning('Booking inquiry saved but no admin email is configured for notifications.', [
                'inquiry_id' => $inquiry->id,
            ]);

            return;
        }

        try {
            Mail::to($recipients)->send(new BookingInquiryReceivedAdmin($inquiry));
        } catch (\Throwable $e) {
            Log::error('Failed to send admin booking notification email.', [
                'inquiry_id' => $inquiry->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function sendCustomerEmail(BookingInquiry $inquiry): void
    {
        if (! config('booking_notifications.send_customer_email', true)) {
            return;
        }

        if (! filter_var($inquiry->email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($inquiry->email)->send(new BookingInquiryReceivedCustomer($inquiry));
        } catch (\Throwable $e) {
            Log::error('Failed to send customer booking confirmation email.', [
                'inquiry_id' => $inquiry->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function sendWhatsAppNotifications(BookingInquiry $inquiry): void
    {
        if (! $this->whatsApp->isConfigured()) {
            return;
        }

        $adminPhone = $this->whatsApp->adminRecipientPhone();
        if ($adminPhone !== null) {
            try {
                $this->whatsApp->send($adminPhone, $this->whatsApp->formatAdminMessage($inquiry));
            } catch (\Throwable $e) {
                Log::error('Failed to send admin WhatsApp booking notification.', [
                    'inquiry_id' => $inquiry->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (! config('booking_notifications.whatsapp.notify_customer', false)) {
            return;
        }

        $customerPhone = $this->whatsApp->normalizePhone($inquiry->phone);
        if ($customerPhone === null) {
            return;
        }

        try {
            $this->whatsApp->send($customerPhone, $this->whatsApp->formatCustomerMessage($inquiry));
        } catch (\Throwable $e) {
            Log::error('Failed to send customer WhatsApp booking notification.', [
                'inquiry_id' => $inquiry->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}