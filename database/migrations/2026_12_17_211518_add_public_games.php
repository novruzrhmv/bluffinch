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
        Schema::table('rooms', function (Blueprint $table) {
            $table->boolean('is_public')->default(false);
            // Holds the language while strangers can still be seated. Being unique, it allows one open room per language.
            $table->string('queue', 5)->nullable()->unique();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            // No foreign keys: rooms and players are deleted after a day, and reports have to outlive them.
            $table->unsignedBigInteger('reporter_id');
            $table->unsignedBigInteger('reported_id');
            $table->string('nickname');
            $table->json('answers');
            $table->timestamps();

            $table->unique(['reported_id', 'reporter_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropUnique(['queue']);
            $table->dropColumn(['is_public', 'queue']);
        });
    }
};
