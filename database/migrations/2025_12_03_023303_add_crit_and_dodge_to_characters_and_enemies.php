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
            $table->decimal('crit_rate', 5, 2)->default(5.00)->after('max_stamina')->comment('暴击率(%)');
            $table->decimal('dodge_rate', 5, 2)->default(5.00)->after('crit_rate')->comment('闪避率(%)');
        });
        
        Schema::table('enemies', function (Blueprint $table) {
            $table->decimal('crit_rate', 5, 2)->default(5.00)->after('experience_reward')->comment('暴击率(%)');
            $table->decimal('dodge_rate', 5, 2)->default(5.00)->after('crit_rate')->comment('闪避率(%)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn(['crit_rate', 'dodge_rate']);
        });
        
        Schema::table('enemies', function (Blueprint $table) {
            $table->dropColumn(['crit_rate', 'dodge_rate']);
        });
    }
};
