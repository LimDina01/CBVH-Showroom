<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_items', function (Blueprint $table) {
            $table->id();
            $table->string('item_no', 50)->unique();
            $table->string('bc_id', 100)->nullable();
            $table->string('description', 255);
            $table->string('jewelry_type', 40)->default('Other')->index();
            $table->string('item_category', 50)->default('FIN')->index();
            $table->string('unit_of_measure', 20)->default('PCS');
            $table->decimal('unit_price', 14, 2)->default(0)->index();
            $table->decimal('inventory', 10, 2)->default(0)->index();
            $table->boolean('has_assembly_bom')->default(false);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};
