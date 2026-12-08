<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer_routes', function (Blueprint $table) {
            $table->id();
            $table->string('from_place', 120);
            $table->string('to_place', 120);
            $table->string('slug', 160)->unique();
            $table->string('region', 80)->nullable();
            $table->boolean('is_airport_route')->default(false);
            $table->unsignedSmallInteger('distance_km')->nullable();
            $table->string('duration_hint', 80)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('transfer_route_fares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_route_id')->constrained()->cascadeOnDelete();
            $table->string('vehicle_type', 20);
            $table->decimal('price_one_way', 12, 2);
            $table->decimal('price_round_trip', 12, 2)->nullable();
            $table->unsignedTinyInteger('max_passengers')->default(4);
            $table->timestamps();
            $table->unique(['transfer_route_id', 'vehicle_type']);
        });

        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->foreignId('transfer_route_id')->nullable()->after('tour_package_id')->constrained()->nullOnDelete();
            $table->string('vehicle_type', 20)->nullable()->after('train_class');
            $table->string('transfer_trip_type', 20)->nullable()->after('vehicle_type');
            $table->decimal('quoted_fare', 12, 2)->nullable()->after('transfer_trip_type');
        });
    }

    public function down(): void
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transfer_route_id');
            $table->dropColumn(['vehicle_type', 'transfer_trip_type', 'quoted_fare']);
        });

        Schema::dropIfExists('transfer_route_fares');
        Schema::dropIfExists('transfer_routes');
    }
};