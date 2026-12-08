<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'agent@tours.local'],
            [
                'name' => 'Rahul Sharma',
                'phone' => '+91 9876500001',
                'password' => 'password',
                'is_admin' => false,
                'is_agent' => true,
                'agent_is_active' => true,
                'agency_name' => 'Himalayan Trails Manali',
                'agent_code' => 'HTMANALI',
                'commission_percent' => 12,
            ],
        );
    }
}