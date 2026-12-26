<?php

namespace Database\Factories;

use App\Enums\Pack;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 1_000_000);

        return [
            'pack' => fake()->randomElement(Pack::cases()),
            'locale' => 'en',
            'prompt' => "Strange fact {$number} is about ____.",
            'answer' => "truth {$number}",
            'aliases' => [],
            'decoys' => ["first decoy {$number}", "second decoy {$number}"],
            'explanation' => "Reason {$number}.",
            'source_url' => 'https://example.com/source',
        ];
    }
}
