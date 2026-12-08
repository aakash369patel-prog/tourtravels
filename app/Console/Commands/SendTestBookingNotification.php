<?php

namespace App\Console\Commands;

use App\Models\BookingInquiry;
use App\Models\TourPackage;
use App\Services\BookingInquiryNotificationService;
use Illuminate\Console\Command;

class SendTestBookingNotification extends Command
{
    protected $signature = 'bookings:test-notifications
                            {--email= : Customer email for the test message}
                            {--type=tour : tour or train}';

    protected $description = 'Send sample tour/train enquiry emails (and WhatsApp if configured)';

    public function handle(BookingInquiryNotificationService $notifications): int
    {
        $type = $this->option('type') === 'train' ? 'train' : 'tour';
        $packageId = $type === 'tour' ? TourPackage::query()->value('id') : null;

        $inquiry = BookingInquiry::query()->create([
            'tour_package_id' => $packageId,
            'inquiry_type' => $type,
            'name' => 'Test Guest',
            'email' => $this->option('email') ?: 'guest@example.com',
            'phone' => '+91 9876543210',
            'travel_date' => now()->addDays(14)->toDateString(),
            'travelers_count' => 2,
            'from_station' => $type === 'train' ? 'NDLS' : null,
            'to_station' => $type === 'train' ? 'KLK' : null,
            'train_class' => $type === 'train' ? 'SL' : null,
            'message' => 'This is a test enquiry from bookings:test-notifications.',
            'status' => 'new',
        ]);

        $notifications->send($inquiry);

        $recipients = implode(', ', $notifications->adminRecipientEmails());
        $this->info("Test inquiry #{$inquiry->id} created.");
        $this->line("Admin email recipients: {$recipients}");
        $this->line('Customer email: '.$inquiry->email);
        $this->line('Mail driver: '.config('mail.default'));
        $this->comment('If MAIL_MAILER=log, check storage/logs/laravel.log for message bodies.');

        return self::SUCCESS;
    }
}