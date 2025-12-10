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
        Schema::create('heroic_spirits', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('英灵名称');
            $table->string('title')->nullable()->comment('称号');
            $table->text('description')->comment('描述');
            $table->string('avatar')->nullable()->comment('头像');
            $table->integer('base_attack')->comment('基础攻击力');
            $table->integer('base_defense')->comment('基础防御力');
            $table->integer('base_max_hp')->comment('基础最大生命值');
            $table->integer('base_max_stamina')->default(100)->comment('基础最大体力');
            $table->integer('base_max_mp')->default(50)->comment('基础最大MP');
            $table->decimal('base_crit_rate', 5, 2)->default(5.00)->comment('基础暴击率(%)');
            $table->decimal('base_crit_damage', 5, 2)->default(150.00)->comment('基础暴击伤害(%)');
            $table->decimal('base_dodge_rate', 5, 2)->default(5.00)->comment('基础闪避率(%)');
            $table->string('rarity')->default('common')->comment('稀有度: common, rare, epic, legendary');
            $table->integer('price')->default(0)->comment('获取价格，0表示不可购买');
            $table->timestamps();
        });
        
        // 角色拥有的英灵关系表
        Schema::create('character_heroic_spirit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->foreignId('heroic_spirit_id')->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(false)->comment('是否激活/附体');
            $table->timestamps();
            
            $table->unique(['character_id', 'heroic_spirit_id']);
        });
        
        // 英灵专属技能表
        Schema::create('heroic_spirit_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('heroic_spirit_id')->constrained()->onDelete('cascade');
            $table->string('name')->comment('技能名称');
            $table->string('type')->comment('技能类型');
            $table->text('description')->comment('技能描述');
            $table->integer('trigger_rate')->default(100)->comment('触发概率(%)');
            $table->string('trigger_timing')->nullable()->comment('触发时机');
            $table->integer('effect_value')->default(0)->comment('效果数值');
            $table->integer('stamina_cost')->default(0)->comment('体力消耗');
            $table->integer('mp_cost')->default(0)->comment('MP消耗');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('heroic_spirit_skills');
        Schema::dropIfExists('character_heroic_spirit');
        Schema::dropIfExists('heroic_spirits');
    }
};
