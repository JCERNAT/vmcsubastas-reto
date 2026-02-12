<?php

use App\Interfaces\Repositories\FilmRepositoryInterface;
use App\Models\Film;
use App\Services\FilmService;

uses(Tests\TestCase::class);

beforeEach(function (): void {
    $this->repository = Mockery::mock(FilmRepositoryInterface::class);
    $this->service = new FilmService($this->repository);
});

afterEach(function (): void {
    Mockery::close();
});

it('obtiene una película por id cuando existe', function (): void {
    $film = new Film([
        'id' => 1,
        'title' => 'Punku',
        'episode_id' => 55,
        'opening_crawl' => 'Sinopsis',
        'director' => 'Director',
        'producer' => 'Producer',
        'release_date' => '1977-05-25',
        'characters' => [],
        'planets' => [],
        'starships' => [],
        'vehicles' => [],
        'species' => [],
        'url' => 'https://swapi.py4e.com/api/films/1/',
    ]);
    $film->id = 1;
    $film->created_at = now();
    $film->updated_at = now();

    $this->repository
        ->shouldReceive('findById')
        ->once()
        ->with(1)
        ->andReturn($film);

    $result = $this->service->findById(1);

    expect($result)->toBeArray()
        ->and($result['titulo'])->toBe('Punku')
        ->and($result['codigo_episodio'])->toBe(55);
});

it('devuelve null cuando la película no existe', function (): void {
    $this->repository
        ->shouldReceive('findById')
        ->once()
        ->with(999)
        ->andReturn(null);

    $result = $this->service->findById(999);

    expect($result)->toBeNull();
});

it('lista todas las películas', function (): void {
    $films = \Illuminate\Database\Eloquent\Collection::make([
        (new Film(['title' => 'A New Hope', 'episode_id' => 4]))->setRelation('', null),
    ]);

    $this->repository
        ->shouldReceive('getAll')
        ->once()
        ->andReturn($films);

    $result = $this->service->list();

    expect($result)->toBeArray();
});

it('registra una película y devuelve datos en formato API', function (): void {
    $data = [
        'titulo' => 'Punku',
        'codigo_episodio' => 55,
        'sinopsis' => 'Sinopsis',
        'director' => 'Director',
        'productor' => 'Producer',
        'fecha_lanzamiento' => '1977-05-25',
        'personajes' => [],
        'planetas' => [],
        'naves_estelares' => [],
        'vehiculos' => [],
        'especies' => [],
        'enlace' => 'https://swapi.py4e.com/api/films/1/',
    ];

    $film = new Film();
    $film->id = 1;
    $film->title = 'Punku';
    $film->episode_id = 55;
    $film->opening_crawl = 'Sinopsis';
    $film->director = 'Director';
    $film->producer = 'Producer';
    $film->release_date = '1977-05-25';
    $film->characters = [];
    $film->planets = [];
    $film->starships = [];
    $film->vehicles = [];
    $film->species = [];
    $film->url = 'https://swapi.py4e.com/api/films/1/';
    $film->created_at = now();
    $film->updated_at = now();

    $this->repository
        ->shouldReceive('create')
        ->once()
        ->andReturn($film);

    $result = $this->service->register($data);

    expect($result)->toBeArray()
        ->and($result['titulo'])->toBe('Punku')
        ->and($result['codigo_episodio'])->toBe(55)
        ->and($result['enlace'])->toBe('https://swapi.py4e.com/api/films/1/');
});
