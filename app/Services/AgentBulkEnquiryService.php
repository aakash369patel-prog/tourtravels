<?php

namespace App\Services;

use App\Models\BookingInquiry;
use App\Models\TourPackage;
use App\Models\User;
use App\Support\AgentNetPricing;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AgentBulkEnquiryService
{
    public function __construct(
        private readonly BookingInquiryNotificationService $notifications,
    ) {}

    /**
     * @param  list<array{tour_package_id: int, adults: int, children?: int, travel_date?: string|null}>  $lines
     * @return Collection<int, BookingInquiry>
     */
    public function submit(User $agent, array $client, array $lines, ?string $notes = null): Collection
    {
        $batchId = (string) Str::uuid();
        $created = collect();

        foreach ($lines as $index => $line) {
            $package = TourPackage::query()->where('id', $line['tour_package_id'])->where('is_active', true)->first();
            if (! $package) {
                continue;
            }

            $adults = max(1, min(20, (int) ($line['adults'] ?? 1)));
            $children = max(0, min(20, (int) ($line['children'] ?? 0)));
            $travelers = $adults + $children;
            $quote = AgentNetPricing::quote($agent, $package, $adults, $children);

            $messageParts = [
                '[B2B agent enquiry — batch '.$batchId.']',
                'Agency: '.($agent->agency_name ?: $agent->name).' (code: '.($agent->agent_code ?: 'n/a').')',
                'Line '.($index + 1).': '.$package->title,
                'Retail est.: ₹'.number_format($quote['retail_total'], 0).' | Net est.: ₹'.number_format($quote['net_total'], 0).' | Commission est.: ₹'.number_format($quote['commission_amount'], 0),
            ];
            if ($notes) {
                $messageParts[] = 'Agent notes: '.$notes;
            }

            $inquiry = BookingInquiry::query()->create([
                'tour_package_id' => $package->id,
                'inquiry_type' => 'tour',
                'channel' => 'agent',
                'agent_batch_id' => $batchId,
                'agent_id' => $agent->id,
                'user_id' => null,
                'name' => $client['name'],
                'email' => $client['email'],
                'phone' => $client['phone'],
                'travel_date' => $line['travel_date'] ?? null,
                'travelers_count' => $travelers,
                'message' => implode("\n", $messageParts),
                'estimated_retail_total' => $quote['retail_total'],
                'estimated_net_total' => $quote['net_total'],
                'estimated_commission' => $quote['commission_amount'],
                'status' => 'new',
            ]);

            $this->notifications->send($inquiry);
            $created->push($inquiry);
        }

        return $created;
    }
}