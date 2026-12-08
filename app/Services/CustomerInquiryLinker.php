<?php

namespace App\Services;

use App\Models\BookingInquiry;
use App\Models\User;

class CustomerInquiryLinker
{
    public function linkForUser(User $user): int
    {
        if ($user->is_admin || $user->is_agent) {
            return 0;
        }

        return BookingInquiry::query()
            ->whereNull('user_id')
            ->where('email', $user->email)
            ->update(['user_id' => $user->id]);
    }
}