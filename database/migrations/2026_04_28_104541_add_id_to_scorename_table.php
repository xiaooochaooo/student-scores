<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('scorename', function (Blueprint $table) {
            $table->id()->first(); // 添加id字段作为主键，并放在第一位
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scorename', function (Blueprint $table) {
            $table->dropColumn('id');
        });
    }
};
