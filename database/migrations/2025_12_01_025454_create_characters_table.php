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
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->integer('level')->default(1);
            $table->bigInteger('experience')->default(0);
            $table->bigInteger('experience_to_next_level')->default(100);
            $table->integer('attack')->default(10);
            $table->integer('defense')->default(10);
            $table->integer('max_hp')->default(100);
            $table->integer('current_hp')->default(100);
            $table->integer('stamina')->default(100);
            $table->integer('max_stamina')->default(100);
            $table->boolean('is_auto_battle')->default(true);
            $table->integer('auto_battle_target_level')->default(1);
            $table->timestamp('last_battle_at')->nullable();
            $table->integer('total_battles')->default(0);
            $table->integer('total_wins')->default(0);
            $table->integer('total_losses')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
