<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->longText('description')->nullable();
            $table->longText('itinerary')->nullable();
            $table->string('inclusions')->nullable();
            $table->unsignedSmallInteger('duration_nights')->default(0);
            $table->unsignedSmallInteger('duration_days')->default(0);
            $table->string('departure_city')->nullable();
            $table->json('destinations')->nullable();
            $table->decimal('price_original', 12, 2)->default(0);
            $table->decimal('price_discounted', 12, 2)->default(0);
            $table->unsignedTinyInteger('discount_percent')->default(0);
            $table->string('price_unit')->default('per person');
            $table->decimal('book_advance_amount', 12, 2)->nullable();
            $table->boolean('is_customizable')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('section_tag')->nullable();
            $table->string('image')->nullable();
            $table->date('valid_till')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};