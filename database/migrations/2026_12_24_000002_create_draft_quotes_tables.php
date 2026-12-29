<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('draft_quotes', function (Blueprint $table) {
            $table->id();
            $table->string('draft_no', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('customer_no', 50)->nullable()->index();
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 50)->nullable();
            $table->boolean('is_custom_order')->default(false);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('draft')->index(); // draft | synced
            $table->string('bc_quote_no', 50)->nullable()->index();
            $table->string('bc_quote_id', 100)->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('draft_quote_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('draft_quote_id')->constrained('draft_quotes')->cascadeOnDelete();
            $table->string('item_no', 50)->index();
            $table->string('description', 255);
            $table->text('material_specs')->nullable();
            $table->string('item_category', 50)->nullable();
            $table->string('unit_of_measure', 20)->default('PCS');
            $table->decimal('quantity', 10, 2)->default(1);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->decimal('last_direct_cost', 14, 2)->default(0);
            $table->decimal('inventory', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draft_quote_items');
        Schema::dropIfExists('draft_quotes');
    }
};
