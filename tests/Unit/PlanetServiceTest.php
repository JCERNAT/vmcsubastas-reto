<?php

use App\Services\PlanetService;
use Illuminate\Support\Facades\Http;

uses(Tests\TestCase::class);

beforeEach(function (): void {
    $this->service = new PlanetService();
});

it('obtiene un planeta por id desde SWAPI', function (): void {
    Http::fake([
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

    $result = $this->service->findById(1);

    expect($result)->toBeArray()
        ->and($result['nombre'])->toBe('Tatooine')
        ->and($result['clima'])->toBe('arid')
        ->and($result['terreno'])->toBe('desert');
});

it('devuelve código de estado cuando SWAPI falla en findById', function (): void {
    Http::fake([
        'swapi.py4e.com/api/planets/999' => Http::response([], 404),
    ]);

    $result = $this->service->findById(999);

    expect($result)->toBe(404);
});

it('lista planetas desde SWAPI', function (): void {
    Http::fake([
        'swapi.py4e.com/api/planets' => Http::response([
            'results' => [
                [
                    'name' => 'Tatooine',
                    'climate' => 'arid',
                    'terrain' => 'desert',
                    'url' => 'https://swapi.py4e.com/api/planets/1/',
                ],
            ],
        ], 200),
    ]);

    $result = $this->service->list();

    expect($result)->toBeArray()
        ->and($result)->toHaveCount(1)
        ->and($result[0]['nombre'])->toBe('Tatooine')
        ->and($result[0]['clima'])->toBe('arid');
});

it('devuelve código de estado cuando SWAPI falla en list', function (): void {
    Http::fake([
        'swapi.py4e.com/api/planets' => Http::response([], 500),
    ]);

    $result = $this->service->list();

    expect($result)->toBe(500);
});

it('parsea correctamente un planeta de SWAPI a formato español', function (): void {
    $planet = [
        'name' => 'Alderaan',
        'climate' => 'temperate',
        'diameter' => '12500',
        'gravity' => '1 standard',
        'orbital_period' => '364',
        'population' => '2000000000',
        'rotation_period' => '24',
        'surface_water' => '40',
        'terrain' => 'grasslands, mountains',
        'url' => 'https://swapi.py4e.com/api/planets/2/',
        'created' => '2014-12-10T11:35:48.479000Z',
        'edited' => '2014-12-20T20:58:18.420000Z',
        'films' => ['https://swapi.py4e.com/api/films/1/'],
        'residents' => [],
    ];

    $parsed = $this->service->parsePlanet($planet);

    expect($parsed)->toBeArray()
        ->and($parsed['nombre'])->toBe('Alderaan')
        ->and($parsed['clima'])->toBe('temperate')
        ->and($parsed['diametro'])->toBe('12500')
        ->and($parsed['periodo_orbital'])->toBe('364')
        ->and($parsed['peliculas'])->toBeArray();
});
