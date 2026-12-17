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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('pack');
            $table->string('locale', 5);
            $table->string('prompt');
            $table->string('answer');
            $table->json('aliases');
            $table->json('decoys');
            $table->string('source_url');
            $table->timestamps();

            $table->index(['locale', 'pack']);
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->char('code', 4)->unique();
            $table->string('channel', 40)->unique();
            $table->string('locale', 5);
            $table->string('pack')->nullable();
            $table->unsignedTinyInteger('round_count');
            $table->unsignedTinyInteger('current_round')->default(0);
            $table->string('phase');
            $table->timestamp('phase_ends_at')->nullable();
            $table->unsignedInteger('revision')->default(0);
            $table->timestamps();
        });

        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('nickname');
            $table->string('bird');
            $table->unsignedInteger('score')->default(0);
            $table->timestamp('last_seen_at');
            $table->timestamp('left_at')->nullable();
            $table->timestamps();

            $table->unique(['room_id', 'bird']);
        });

        Schema::create('rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained();
            $table->unsignedTinyInteger('number');
            $table->timestamps();

            $table->unique(['room_id', 'number']);
        });

        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('round_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('text');
            $table->string('normalized');
            $table->boolean('is_truth')->default(false);
            $table->unsignedTinyInteger('position')->nullable();
            $table->timestamps();

            $table->unique(['round_id', 'normalized']);
            $table->unique(['round_id', 'player_id']);
        });

        Schema::create('picks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('round_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('answer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tagged_answer_id')->nullable()->constrained('answers')->cascadeOnDelete();
            $table->foreignId('tagged_player_id')->nullable()->constrained('players')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['round_id', 'player_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('picks');
        Schema::dropIfExists('answers');
        Schema::dropIfExists('rounds');
        Schema::dropIfExists('players');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('questions');
    }
};
