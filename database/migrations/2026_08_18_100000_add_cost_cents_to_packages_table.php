<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            // Owner-only cost of delivering this package (printing, travel,
            // assistant fee, etc.) — used to estimate profit margin. Nullable:
            // packages created before this feature have no cost recorded yet.
            $table->unsignedInteger('cost_cents')->nullable()->after('price_cents');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('cost_cents');
        });
    }
};
