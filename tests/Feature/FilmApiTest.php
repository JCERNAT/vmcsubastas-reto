<?php

use App\Models\Film;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lista películas devolviendo 200 y estructura message/data', function (): void {
    Film::factory()->count(2)->create();

    $response = $this->getJson('/api/films');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'message',
            'data' => [
                '*' => [
                    'id',
                    'titulo',
                    'codigo_episodio',
                    'sinopsis',
                    'director',
                    'productor',
                    'fecha_lanzamiento',
                    'personajes',
                    'planetas',
                    'naves_estelares',
                    'vehiculos',
                    'especies',
                    'enlace',
                ],
            ],
        ]);
});

it('muestra una película por id cuando existe', function (): void {
    $film = Film::factory()->create(['title' => 'A New Hope', 'episode_id' => 4]);

    $response = $this->getJson('/api/films/' . $film->id);

    $response->assertStatus(200)
        ->assertJsonPath('data.titulo', 'A New Hope')
        ->assertJsonPath('data.codigo_episodio', 4)
        ->assertJsonPath('message', 'Informacion de la peliculas');
});

it('devuelve 404 cuando la película no existe', function (): void {
    $response = $this->getJson('/api/films/99999');

    $response->assertStatus(404)
        ->assertJsonPath('message', 'Pelicula no encontrada');
});

it('registra una película por POST y devuelve 200 con datos en español', function (): void {
    $payload = [
        'titulo' => 'Punku',
        'codigo_episodio' => 55,
        'sinopsis' => 'Punku es un inca que pasa por muchas aventuras.',
        'director' => 'Son Goku',
        'productor' => 'Krilin',
        'fecha_lanzamiento' => '1977-05-25',
        'personajes' => ['https://swapi.py4e.com/api/people/1/'],
        'planetas' => ['https://swapi.py4e.com/api/planets/1/'],
        'naves_estelares' => [],
        'vehiculos' => [],
        'especies' => [],
        'enlace' => 'https://swapi.py4e.com/api/films/1/',
    ];

    $response = $this->postJson('/api/films', $payload);

    $response->assertStatus(200)
        ->assertJsonPath('message', 'La pelicula. Punku fue registrada.')
        ->assertJsonPath('data.titulo', 'Punku')
        ->assertJsonPath('data.codigo_episodio', 55)
        ->assertJsonPath('data.enlace', 'https://swapi.py4e.com/api/films/1/');

    $this->assertDatabaseHas('films', [
        'title' => 'Punku',
        'episode_id' => 55,
    ]);
});
