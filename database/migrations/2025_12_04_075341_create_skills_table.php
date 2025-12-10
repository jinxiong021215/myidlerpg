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
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['attack', 'buff', 'heal']); // 攻击、增益、恢复
            $table->text('description');
            $table->integer('trigger_rate')->default(0); // 触发概率(%)
            $table->string('trigger_timing')->default('each_turn'); // 触发时机: each_turn, start_battle
            $table->integer('effect_value')->default(0); // 效果值
            $table->integer('stamina_cost')->default(0); // 体力消耗
            $table->integer('price')->default(0); // 价格
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
