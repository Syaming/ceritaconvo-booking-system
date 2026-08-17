<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('addons', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropUnique(['brand_id', 'code']);
            $table->dropIndex(['brand_id', 'is_active']);
            $table->dropColumn('brand_id');

            $table->unique('code');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('addons', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropIndex(['is_active']);

            $table->foreignId('brand_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->unique(['brand_id', 'code']);
            $table->index(['brand_id', 'is_active']);
        });
    }
};
