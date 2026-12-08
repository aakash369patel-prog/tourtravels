<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->foreignId('coupon_id')->nullable()->after('link_url')->constrained('coupons')->nullOnDelete();
        });

        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->string('coupon_code', 40)->nullable()->after('message');
            $table->decimal('coupon_discount', 12, 2)->nullable()->after('coupon_code');
        });

        Schema::table('package_payments', function (Blueprint $table) {
            $table->foreignId('coupon_id')->nullable()->after('tour_package_id')->constrained('coupons')->nullOnDelete();
            $table->string('coupon_code', 40)->nullable()->after('coupon_id');
            $table->decimal('coupon_discount', 12, 2)->nullable()->after('coupon_code');
            $table->decimal('subtotal_before_coupon', 12, 2)->nullable()->after('coupon_discount');
        });
    }

    public function down(): void
    {
        Schema::table('package_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coupon_id');
            $table->dropColumn(['coupon_code', 'coupon_discount', 'subtotal_before_coupon']);
        });

        Schema::table('booking_inquiries', function (Blueprint $table) {
            $table->dropColumn(['coupon_code', 'coupon_discount']);
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coupon_id');
        });
    }
};