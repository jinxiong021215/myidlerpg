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
            $table->timestamp('last_quick_stamina_restore_at')->nullable()->after('last_battle_at');
            $table->integer('quick_stamina_restore_count')->default(0)->after('last_quick_stamina_restore_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn(['last_quick_stamina_restore_at', 'quick_stamina_restore_count']);
        });
    }
};
