<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
        });

        Schema::create('package_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tour_package_id')->constrained()->cascadeOnDelete();
            $table->string('receipt_number')->unique();
            $table->string('status', 20)->default('pending');
            $table->decimal('estimated_total', 12, 2);
            $table->decimal('advance_amount', 12, 2);
            $table->decimal('balance_due', 12, 2);
            $table->unsignedSmallInteger('adults')->default(1);
            $table->unsignedSmallInteger('children')->default(0);
            $table->json('line_items');
            $table->string('currency', 3)->default('INR');
            $table->string('gateway', 20)->default('razorpay');
            $table->string('gateway_order_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_payments');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }
};