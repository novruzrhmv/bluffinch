<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->unsignedSmallInteger('game')->default(1);
        });

        Schema::table('rounds', function (Blueprint $table) {
            $table->unsignedSmallInteger('game')->default(1);

            // Added before the old one goes, because MySQL needs an index on room_id at all times.
            $table->unique(['room_id', 'game', 'number']);
            $table->dropUnique(['room_id', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Round numbers repeat from the second game on, which the old index does not allow.
        DB::table('rounds')->where('game', '>', 1)->delete();

        Schema::table('rounds', function (Blueprint $table) {
            $table->unique(['room_id', 'number']);
            $table->dropUnique(['room_id', 'game', 'number']);
            $table->dropColumn('game');
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('game');
        });
    }
};
