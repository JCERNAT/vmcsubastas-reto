<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PlanetService;
use Illuminate\Http\JsonResponse;

/**
 * Controlador API de planetas.
 * Delega el consumo de SWAPI en PlanetService y retorna respuestas JSON.
 */
class PlanetController extends Controller
{
    public function __construct(
        private readonly PlanetService $planetService
    ) {
    }

    /**
     * Lista todos los planetas desde SWAPI.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $response = $this->planetService->list();

        if ($response === 404 || is_int($response)) {
            return response()->json([
                'message' => 'Ocurrio un error al obtener el listado de planetas',
                'data' => (object) [],
            ], $response === 404 ? 404 : 500);
        }

        return response()->json([
            'message' => 'Listado de planetas',
            'data' => $response,
        ]);
    }

    /**
     * Muestra un planeta por ID desde SWAPI.
     *
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        $response = $this->planetService->findById($id);

        if ($response === 404 || is_int($response)) {
            return response()->json([
                'message' => "El planeta {$id} es inexistente",
                'data' => (object) [],
            ], $response === 404 ? 404 : 500);
        }

        return response()->json([
            'message' => 'Informacion del planeta',
            'data' => $response,
        ]);
    }
}
