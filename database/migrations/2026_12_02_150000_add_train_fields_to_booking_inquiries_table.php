<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->string('inquiry_type', 20)->default('tour')->after('tour_package_id');
            $table->string('from_station')->nullable()->after('travel_date');
            $table->string('to_station')->nullable()->after('from_station');
            $table->string('train_class')->nullable()->after('to_station');
        });
    }

    public function down(): void
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->dropColumn(['inquiry_type', 'from_station', 'to_station', 'train_class']);
        });
    }
};