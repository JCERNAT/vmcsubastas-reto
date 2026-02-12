<?php

namespace App\Services;

use App\Interfaces\Repositories\FilmRepositoryInterface;
use App\Models\Film;

/**
 * Servicio de películas.
 * Orquesta la lógica de negocio y el acceso a datos a través del repositorio.
 */
class FilmService
{
    /**
     * Mapeo de claves API (español) a columnas de BD (inglés).
     *
     * @var array<string, string>
     */
    private const API_TO_DB_KEYS = [
        'titulo' => 'title',
        'codigo_episodio' => 'episode_id',
        'sinopsis' => 'opening_crawl',
        'director' => 'director',
        'productor' => 'producer',
        'fecha_lanzamiento' => 'release_date',
        'personajes' => 'characters',
        'planetas' => 'planets',
        'naves_estelares' => 'starships',
        'vehiculos' => 'vehicles',
        'especies' => 'species',
        'enlace' => 'url',
    ];

    public function __construct(
        private readonly FilmRepositoryInterface $filmRepository
    ) {
    }

    /**
     * Busca una película por ID.
     *
     * @param int $id
     * @return array<string, mixed>|null Datos en formato API (español) o null si no existe.
     */
    public function findById(int $id): ?array
    {
        $film = $this->filmRepository->findById($id);

        return $film !== null ? $this->filmToApiFormat($film) : null;
    }

    /**
     * Obtiene el listado de todas las películas en formato API.
     *
     * @return array<int, array<string, mixed>>
     */
    public function list(): array
    {
        $films = $this->filmRepository->getAll();

        return $films->map(fn (Film $film) => $this->filmToApiFormat($film))->all();
    }

    /**
     * Registra una nueva película. Acepta datos en formato API (español).
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed> Película creada en formato API.
     * @throws \Throwable
     */
    public function register(array $data): array
    {
        $dbData = $this->apiToDbFormat($data);
        $film = $this->filmRepository->create($dbData);

        return $this->filmToApiFormat($film);
    }

    /**
     * Convierte un modelo Film a array con claves en español (formato API).
     *
     * @param Film $film
     * @return array<string, mixed>
     */
    private function filmToApiFormat(Film $film): array
    {
        return [
            'id' => $film->id,
            'titulo' => $film->title,
            'codigo_episodio' => $film->episode_id,
            'sinopsis' => $film->opening_crawl,
            'director' => $film->director,
            'productor' => $film->producer,
            'fecha_lanzamiento' => $film->release_date?->format('Y-m-d'),
            'personajes' => $film->characters ?? [],
            'planetas' => $film->planets ?? [],
            'naves_estelares' => $film->starships ?? [],
            'vehiculos' => $film->vehicles ?? [],
            'especies' => $film->species ?? [],
            'enlace' => $film->url,
            'creado_en' => $film->created_at?->toIso8601String(),
            'editado_en' => $film->updated_at?->toIso8601String(),
        ];
    }

    /**
     * Convierte datos en formato API (español) a formato de BD (inglés).
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function apiToDbFormat(array $data): array
    {
        $db = [];
        foreach (self::API_TO_DB_KEYS as $apiKey => $dbKey) {
            if (array_key_exists($apiKey, $data)) {
                $db[$dbKey] = $data[$apiKey];
            }
        }

        return $db;
    }
}
