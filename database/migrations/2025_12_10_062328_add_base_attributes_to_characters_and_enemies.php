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
        // 为角色表添加基础属性
        Schema::table('characters', function (Blueprint $table) {
            $table->integer('str')->default(5)->after('level'); // 力量
            $table->integer('int')->default(5)->after('str'); // 智力
            $table->integer('dex')->default(5)->after('int'); // 敏捷
            $table->integer('con')->default(5)->after('dex'); // 体质
            $table->integer('vit')->default(5)->after('con'); // 防御
            
            // 添加命中和回避的基础值
            $table->integer('base_hit')->default(100)->after('vit'); // 基础命中
            $table->integer('base_evasion')->default(100)->after('base_hit'); // 基础回避
        });

        // 为敌人表添加基础属性
        Schema::table('enemies', function (Blueprint $table) {
            $table->integer('str')->default(5)->after('level'); // 力量
            $table->integer('int')->default(5)->after('str'); // 智力
            $table->integer('dex')->default(5)->after('int'); // 敏捷
            $table->integer('con')->default(5)->after('dex'); // 体质
            $table->integer('vit')->default(5)->after('con'); // 防御
            
            // 添加命中和回避的基础值
            $table->integer('base_hit')->default(100)->after('vit'); // 基础命中
            $table->integer('base_evasion')->default(100)->after('base_hit'); // 基础回避
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn(['str', 'int', 'dex', 'con', 'vit', 'base_hit', 'base_evasion']);
        });

        Schema::table('enemies', function (Blueprint $table) {
            $table->dropColumn(['str', 'int', 'dex', 'con', 'vit', 'base_hit', 'base_evasion']);
        });
    }
};
