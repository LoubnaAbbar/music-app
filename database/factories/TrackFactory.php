<?php

namespace Database\Factories;

use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition(): array
{
    return [
        'uuid' => fake()->uuid(),
        'title' => fake()->sentence(3),
        'artist' => fake()->name(),
        'image' => 'https://picsum.photos/seed/' . fake()->word() . '/400/400',
        'music' => 'tracks/demo.mp3',
        'display' => fake()->boolean(80),
        'play_count' => fake()->numberBetween(0, 1000),
    ];
}
}
