<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('drop index if exists bookings_brand_date_slot_active_unique');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
        });

        DB::statement(
            'create unique index bookings_date_slot_active_unique '.
            "on bookings (booking_date, time_slot) where status <> 'expired'"
        );
    }

    public function down(): void
    {
        DB::statement('drop index if exists bookings_date_slot_active_unique');

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->after('id')->constrained()->restrictOnDelete();
        });

        DB::statement(
            'create unique index bookings_brand_date_slot_active_unique '.
            "on bookings (brand_id, booking_date, time_slot) where status <> 'expired'"
        );
    }
};
