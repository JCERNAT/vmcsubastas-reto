<?php

namespace Database\Factories;

use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para el modelo Film (películas SWAPI).
 *
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    protected $model = Film::class;

    /**
     * Define el estado por defecto del modelo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $episodeId = fake()->numberBetween(1, 99);

        return [
            'title' => fake()->words(3, true),
            'episode_id' => $episodeId,
            'opening_crawl' => fake()->paragraph(),
            'director' => fake()->name(),
            'producer' => fake()->name(),
            'release_date' => fake()->date(),
            'characters' => [],
            'planets' => [],
            'starships' => [],
            'vehicles' => [],
            'species' => [],
            'url' => 'https://swapi.py4e.com/api/films/' . $episodeId . '/',
        ];
    }
}
