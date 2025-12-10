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
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->foreignId('enemy_id')->constrained()->onDelete('cascade');
            $table->boolean('is_victory')->default(false);
            $table->integer('damage_dealt')->default(0);
            $table->integer('damage_taken')->default(0);
            $table->bigInteger('experience_gained')->default(0);
            $table->text('battle_log')->nullable();
            $table->timestamp('battled_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battles');
    }
};
