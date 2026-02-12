<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Servicio de planetas.
 * Consume la API de Star Wars (SWAPI) y orquesta la respuesta en formato unificado.
 */
class PlanetService
{
    private const SWAPI_BASE_URL = 'https://swapi.py4e.com/api';

    /**
     * Obtiene un planeta por ID desde SWAPI.
     *
     * @param int|string $id
     * @return array<string, mixed>|int Datos del planeta en formato API o código HTTP en caso de error.
     */
    public function findById(int|string $id): array|int
    {
        $response = Http::get(self::SWAPI_BASE_URL . '/planets/' . $id);

        if ($response->failed()) {
            return $response->status();
        }

        return $this->parsePlanet($response->json());
    }

    /**
     * Obtiene el listado de planetas desde SWAPI.
     *
     * @return array<int, array<string, mixed>>|int Lista de planetas o código HTTP en caso de error.
     */
    public function list(): array|int
    {
        $response = Http::get(self::SWAPI_BASE_URL . '/planets');

        if ($response->failed()) {
            return $response->status();
        }

        $results = $response->json('results') ?? [];

        return array_map(fn (array $planet): array => $this->parsePlanet($planet), $results);
    }

    /**
     * Parsea la respuesta de SWAPI al formato unificado en español (compatible con proyecto Node).
     *
     * @param array<string, mixed> $planet
     * @return array<string, mixed>
     */
    public function parsePlanet(array $planet): array
    {
        return [
            'clima' => $planet['climate'] ?? null,
            'creado' => $planet['created'] ?? null,
            'diametro' => $planet['diameter'] ?? null,
            'editado' => $planet['edited'] ?? null,
            'peliculas' => $planet['films'] ?? [],
            'gravedad' => $planet['gravity'] ?? null,
            'nombre' => $planet['name'] ?? null,
            'periodo_orbital' => $planet['orbital_period'] ?? null,
            'poblacion' => $planet['population'] ?? null,
            'residentes' => $planet['residents'] ?? [],
            'periodo_de_rotacion' => $planet['rotation_period'] ?? null,
            'agua_superficial' => $planet['surface_water'] ?? null,
            'terreno' => $planet['terrain'] ?? null,
            'url' => $planet['url'] ?? null,
        ];
    }
}
