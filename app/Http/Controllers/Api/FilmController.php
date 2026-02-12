<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFilmRequest;
use App\Services\FilmService;
use Illuminate\Http\JsonResponse;

/**
 * Controlador API de películas.
 * Delega toda la lógica en FilmService y retorna respuestas JSON.
 */
class FilmController extends Controller
{
    public function __construct(
        private readonly FilmService $filmService
    ) {
    }

    /**
     * Lista todas las películas.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $films = $this->filmService->list();

        return response()->json([
            'message' => 'Lista de películas.',
            'data' => $films,
        ]);
    }

    /**
     * Muestra una película por ID.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $film = $this->filmService->findById((int) $id);

        if ($film === null) {
            return response()->json([
                'message' => 'Pelicula no encontrada',
                'data' => (object) [],
            ], 404);
        }

        return response()->json([
            'message' => 'Informacion de la peliculas',
            'data' => $film,
        ]);
    }

    /**
     * Registra una nueva película.
     *
     * @param StoreFilmRequest $request
     * @return JsonResponse
     */
    public function store(StoreFilmRequest $request): JsonResponse
    {
        $data = $request->validated();

        try {
            $film = $this->filmService->register($data);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al registrar la pelicula.',
                'data' => (object) [],
            ], 500);
        }

        $title = $data['titulo'] ?? $film['titulo'] ?? '';

        return response()->json([
            'message' => "La pelicula. {$title} fue registrada.",
            'data' => $film,
        ]);
    }
}
