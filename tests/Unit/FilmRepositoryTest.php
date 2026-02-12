<?php

use App\Models\Film;
use App\Repositories\FilmRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(Tests\TestCase::class, RefreshDatabase::class);

beforeEach(function (): void {
    $this->repository = new FilmRepository();
});

it('encuentra una película por id cuando existe', function (): void {
    $film = Film::factory()->create(['title' => 'A New Hope', 'episode_id' => 4]);

    $result = $this->repository->findById($film->id);

    expect($result)->toBeInstanceOf(Film::class)
        ->and($result->id)->toBe($film->id)
        ->and($result->title)->toBe('A New Hope');
});

it('devuelve null cuando no existe la película', function (): void {
    $result = $this->repository->findById(99999);

    expect($result)->toBeNull();
});

it('obtiene todas las películas', function (): void {
    Film::factory()->count(3)->create();

    $result = $this->repository->getAll();

    expect($result)->toHaveCount(3);
});

it('crea una película correctamente', function (): void {
    $data = [
        'title' => 'Test Film',
        'episode_id' => 1,
        'opening_crawl' => 'Crawl',
        'director' => 'Director',
        'producer' => 'Producer',
        'release_date' => '1977-05-25',
        'characters' => [],
        'planets' => [],
        'starships' => [],
        'vehicles' => [],
        'species' => [],
        'url' => 'https://swapi.py4e.com/api/films/1/',
    ];

    $film = $this->repository->create($data);

    expect($film)->toBeInstanceOf(Film::class)
        ->and($film->title)->toBe('Test Film')
        ->and($film->id)->not->toBeNull();
    $this->assertDatabaseHas('films', ['title' => 'Test Film']);
});
