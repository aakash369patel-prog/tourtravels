<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_agent')) {
                $table->boolean('is_agent')->default(false)->after('is_admin');
            }
            if (! Schema::hasColumn('users', 'agent_is_active')) {
                $table->boolean('agent_is_active')->default(true)->after('is_agent');
            }
            if (! Schema::hasColumn('users', 'agency_name')) {
                $table->string('agency_name', 160)->nullable()->after('agent_is_active');
            }
            if (! Schema::hasColumn('users', 'agent_code')) {
                $table->string('agent_code', 24)->nullable()->unique()->after('agency_name');
            }
            if (! Schema::hasColumn('users', 'commission_percent')) {
                $table->decimal('commission_percent', 5, 2)->nullable()->after('agent_code');
            }
        });

        Schema::table('tour_packages', function (Blueprint $table) {
            if (! Schema::hasColumn('tour_packages', 'b2b_extra_discount_percent')) {
                $table->unsignedTinyInteger('b2b_extra_discount_percent')->nullable()->after('discount_percent');
            }
        });

        if (! Schema::hasTable('agent_package_rates')) {
            Schema::create('agent_package_rates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('tour_package_id')->constrained()->cascadeOnDelete();
                $table->decimal('net_unit_price', 12, 2);
                $table->timestamps();
                $table->unique(['user_id', 'tour_package_id']);
            });
        }

        Schema::table('booking_inquiries', function (Blueprint $table) {
            if (! Schema::hasColumn('booking_inquiries', 'channel')) {
                $table->string('channel', 20)->default('customer')->after('inquiry_type');
            }
            if (! Schema::hasColumn('booking_inquiries', 'agent_batch_id')) {
                $table->uuid('agent_batch_id')->nullable()->index()->after('channel');
            }
            if (! Schema::hasColumn('booking_inquiries', 'agent_id')) {
                $table->foreignId('agent_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('booking_inquiries', 'estimated_retail_total')) {
                $table->decimal('estimated_retail_total', 12, 2)->nullable()->after('coupon_discount');
            }
            if (! Schema::hasColumn('booking_inquiries', 'estimated_net_total')) {
                $table->decimal('estimated_net_total', 12, 2)->nullable()->after('estimated_retail_total');
            }
            if (! Schema::hasColumn('booking_inquiries', 'estimated_commission')) {
                $table->decimal('estimated_commission', 12, 2)->nullable()->after('estimated_net_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_inquiries', function (Blueprint $table) {
            if (Schema::hasColumn('booking_inquiries', 'agent_id')) {
                $table->dropConstrainedForeignId('agent_id');
            }
            foreach (['channel', 'agent_batch_id', 'estimated_retail_total', 'estimated_net_total', 'estimated_commission'] as $col) {
                if (Schema::hasColumn('booking_inquiries', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('agent_package_rates');

        Schema::table('tour_packages', function (Blueprint $table) {
            if (Schema::hasColumn('tour_packages', 'b2b_extra_discount_percent')) {
                $table->dropColumn('b2b_extra_discount_percent');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['is_agent', 'agent_is_active', 'agency_name', 'agent_code', 'commission_percent'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};