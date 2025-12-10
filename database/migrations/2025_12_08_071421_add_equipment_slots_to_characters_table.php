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
        Schema::table('characters', function (Blueprint $table) {
            // 删除旧的equipment_id
            $table->dropForeign(['equipment_id']);
            $table->dropColumn('equipment_id');
            
            // 添加三个装备槽位
            $table->foreignId('weapon_id')->nullable()->constrained('equipment')->onDelete('set null');
            $table->foreignId('armor_id')->nullable()->constrained('equipment')->onDelete('set null');
            $table->foreignId('accessory_id')->nullable()->constrained('equipment')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            // 恢复旧的equipment_id
            $table->foreignId('equipment_id')->nullable()->constrained()->onDelete('set null');
            
            // 删除新的装备槽位
            $table->dropForeign(['weapon_id']);
            $table->dropForeign(['armor_id']);
            $table->dropForeign(['accessory_id']);
            $table->dropColumn(['weapon_id', 'armor_id', 'accessory_id']);
        });
    }
};
