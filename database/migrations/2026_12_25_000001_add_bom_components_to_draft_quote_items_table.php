<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('draft_quote_items', function (Blueprint $table) {
            $table->json('bom_components')->nullable()->after('inventory');
        });
    }

    public function down(): void
    {
        Schema::table('draft_quote_items', function (Blueprint $table) {
            $table->dropColumn('bom_components');
        });
    }
};
