<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('cancelled_at')->nullable()->after('paid_at');
        });

        DB::statement('drop index if exists bookings_date_slot_active_unique');

        // A cancelled booking should free its slot exactly like an expired one.
        DB::statement(
            'create unique index bookings_date_slot_active_unique '.
            "on bookings (booking_date, time_slot) where status not in ('expired', 'cancelled')"
        );
    }

    public function down(): void
    {
        DB::statement('drop index if exists bookings_date_slot_active_unique');

        DB::statement(
            'create unique index bookings_date_slot_active_unique '.
            "on bookings (booking_date, time_slot) where status <> 'expired'"
        );

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('cancelled_at');
        });
    }
};
