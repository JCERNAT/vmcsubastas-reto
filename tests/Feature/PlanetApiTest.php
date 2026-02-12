<?php

use Illuminate\Support\Facades\Http;

beforeEach(function (): void {
    Http::fake([
        'swapi.py4e.com/api/planets' => Http::response([
            'results' => [
                [
                    'name' => 'Tatooine',
                    'climate' => 'arid',
                    'diameter' => '10465',
                    'gravity' => '1 standard',
                    'orbital_period' => '304',
                    'population' => '200000',
                    'rotation_period' => '23',
                    'surface_water' => '1',
                    'terrain' => 'desert',
                    'url' => 'https://swapi.py4e.com/api/planets/1/',
                    'created' => '2014-12-09T13:50:49.641000Z',
                    'edited' => '2014-12-20T20:58:18.411000Z',
                    'films' => [],
                    'residents' => [],
                ],
            ],
        ], 200),
        'swapi.py4e.com/api/planets/1' => Http::response([
            'name' => 'Tatooine',
            'climate' => 'arid',
            'diameter' => '10465',
            'gravity' => '1 standard',
            'orbital_period' => '304',
            'population' => '200000',
            'rotation_period' => '23',
            'surface_water' => '1',
            'terrain' => 'desert',
            'url' => 'https://swapi.py4e.com/api/planets/1/',
            'created' => '2014-12-09T13:50:49.641000Z',
            'edited' => '2014-12-20T20:58:18.411000Z',
            'films' => [],
            'residents' => [],
        ], 200),
    ]);
});

it('lista planetas desde SWAPI y devuelve 200 con estructura message/data', function (): void {
    $response = $this->getJson('/api/planets');

    $response->assertStatus(200)
        ->assertJsonPath('message', 'Listado de planetas')
        ->assertJsonStructure([
            'message',
            'data' => [
                '*' => [
                    'nombre',
                    'clima',
                    'terreno',
                    'url',
                ],
            ],
        ])
        ->assertJsonPath('data.0.nombre', 'Tatooine')
        ->assertJsonPath('data.0.clima', 'arid');
});

it('muestra un planeta por id desde SWAPI', function (): void {
    $response = $this->getJson('/api/planets/1');

    $response->assertStatus(200)
        ->assertJsonPath('message', 'Informacion del planeta')
        ->assertJsonPath('data.nombre', 'Tatooine')
        ->assertJsonPath('data.clima', 'arid')
        ->assertJsonPath('data.terreno', 'desert');
});

it('devuelve 404 cuando el planeta no existe en SWAPI', function (): void {
    Http::fake([
        'swapi.py4e.com/api/planets/999' => Http::response([], 404),
    ]);

    $response = $this->getJson('/api/planets/999');

    $response->assertStatus(404)
        ->assertJsonPath('message', 'El planeta 999 es inexistente');
});
