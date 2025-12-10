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
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 地区名称
            $table->text('description')->nullable(); // 地区描述
            $table->integer('recommended_level'); // 推荐等级
            $table->string('image')->nullable(); // 地区印象图
            $table->integer('order')->default(0); // 显示顺序
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
