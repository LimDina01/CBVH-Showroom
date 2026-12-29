<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bc_user_id', 50)->nullable()->after('email');
            $table->string('bc_salesperson_code', 50)->nullable()->after('bc_user_id');
            $table->string('role', 30)->default('sales')->after('bc_salesperson_code');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bc_user_id', 'bc_salesperson_code', 'role']);
        });
    }
};
