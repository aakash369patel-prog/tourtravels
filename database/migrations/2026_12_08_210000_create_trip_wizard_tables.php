<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_wizard_destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('region', 80)->nullable();
            $table->string('subtitle', 200)->nullable();
            $table->decimal('price_per_night_3star', 12, 2)->default(0);
            $table->decimal('price_per_night_4star', 12, 2)->default(0);
            $table->decimal('price_per_night_5star', 12, 2)->default(0);
            $table->unsignedTinyInteger('default_nights')->default(2);
            $table->unsignedTinyInteger('min_nights')->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->unsignedTinyInteger('hotel_star')->nullable()->after('transfer_trip_type');
            $table->json('wizard_itinerary')->nullable()->after('hotel_star');
        });
    }

    public function down(): void
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->dropColumn(['hotel_star', 'wizard_itinerary']);
        });

        Schema::dropIfExists('trip_wizard_destinations');
    }
};