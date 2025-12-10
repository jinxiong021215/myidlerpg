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
        Schema::table('skills', function (Blueprint $table) {
            // 修改 type 字段，添加敌人专属技能类型
            $table->enum('type', [
                'attack',      // 攻击
                'buff',        // 增益
                'heal',        // 恢复
                'dot',         // 持续伤害
                'berserk',     // 狂暴
                'lifesteal',   // 吸血
                'counter',     // 反击
                'shield',      // 护盾
                'aoe',         // 范围伤害
                'combo',       // 连击
                'shield_regen',// 护盾再生
                'debuff',      // 减益
                'execute',     // 斩杀
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            // 恢复到原始的三种类型
            $table->enum('type', ['attack', 'buff', 'heal'])->change();
        });
    }
};
