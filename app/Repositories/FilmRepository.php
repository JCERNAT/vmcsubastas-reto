<?php

namespace App\Repositories;

use App\Interfaces\Repositories\FilmRepositoryInterface;
use App\Models\Film;

/**
 * Implementación del repositorio de películas.
 * Encapsula toda la interacción con Eloquent para la entidad Film.
 */
class FilmRepository implements FilmRepositoryInterface
{
    /**
     * Busca una película por su ID.
     *
     * @param int $id
     * @return Film|null
     */
    public function findById(int $id): ?Film
    {
        return Film::find($id);
    }

    /**
     * Obtiene todas las películas.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Film>
     */
    public function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return Film::all();
    }

    /**
     * Crea una nueva película en la base de datos.
     *
     * @param array<string, mixed> $data
     * @return Film
     */
    public function create(array $data): Film
    {
        return Film::create($data);
    }
}
