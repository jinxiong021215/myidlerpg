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
            $table->decimal('crit_damage', 5, 2)->default(150.00)->after('crit_rate');
        });

        Schema::table('enemies', function (Blueprint $table) {
            $table->decimal('crit_damage', 5, 2)->default(150.00)->after('crit_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropColumn('crit_damage');
        });

        Schema::table('enemies', function (Blueprint $table) {
            $table->dropColumn('crit_damage');
        });
    }
};
