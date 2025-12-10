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
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // weapon, armor, accessory
            $table->integer('price')->default(0);
            $table->integer('attack_bonus')->default(0);
            $table->integer('defense_bonus')->default(0);
            $table->integer('hp_bonus')->default(0);
            $table->decimal('crit_rate_bonus', 5, 2)->default(0);
            $table->decimal('crit_damage_bonus', 5, 2)->default(0);
            $table->decimal('dodge_rate_bonus', 5, 2)->default(0);
            $table->string('skill_name')->nullable();
            $table->text('skill_description')->nullable();
            $table->decimal('skill_trigger_rate', 5, 2)->default(0); // 技能触发率
            $table->string('skill_effect_type')->nullable(); // damage, heal, buff
            $table->integer('skill_effect_value')->default(0);
            $table->timestamps();
        });

        // 添加角色装备字段
        Schema::table('characters', function (Blueprint $table) {
            $table->foreignId('equipment_id')->nullable()->constrained('equipment')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropForeign(['equipment_id']);
            $table->dropColumn('equipment_id');
        });
        
        Schema::dropIfExists('equipment');
    }
};
