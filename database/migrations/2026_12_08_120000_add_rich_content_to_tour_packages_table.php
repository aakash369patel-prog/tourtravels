<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->text('exclusions')->nullable()->after('inclusions');
            $table->string('hotel_category')->nullable()->after('exclusions');
            $table->string('best_season')->nullable()->after('hotel_category');
            $table->string('map_query')->nullable()->after('best_season');
            $table->json('gallery')->nullable()->after('image');
            $table->json('itinerary_days')->nullable()->after('itinerary');
            $table->unsignedTinyInteger('child_price_percent')->default(70)->after('price_unit');
            $table->json('price_addons')->nullable()->after('child_price_percent');
        });
    }

    public function down(): void
    {
        Schema::table('tour_packages', function (Blueprint $table) {
            $table->dropColumn([
                'exclusions',
                'hotel_category',
                'best_season',
                'map_query',
                'gallery',
                'itinerary_days',
                'child_price_percent',
                'price_addons',
            ]);
        });
    }
};