<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropUnique(['brand_id', 'slug']);
            $table->dropIndex(['brand_id', 'is_active', 'published_at']);
            $table->dropIndex(['brand_id', 'sort_order']);
            $table->dropColumn('brand_id');

            $table->unique('slug');
            $table->index(['is_active', 'published_at']);
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropIndex(['is_active', 'published_at']);
            $table->dropIndex(['sort_order']);

            $table->foreignId('brand_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->unique(['brand_id', 'slug']);
            $table->index(['brand_id', 'is_active', 'published_at']);
            $table->index(['brand_id', 'sort_order']);
        });
    }
};
