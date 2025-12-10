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
        // 修复所有负数体力，设为0
        \DB::table('characters')
            ->where('stamina', '<', 0)
            ->update(['stamina' => 0]);
        
        // 确保体力不超过上限 (SQLite compatible)
        \DB::statement('UPDATE characters SET stamina = max_stamina WHERE stamina > max_stamina');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 不需要回滚操作
    }
};
