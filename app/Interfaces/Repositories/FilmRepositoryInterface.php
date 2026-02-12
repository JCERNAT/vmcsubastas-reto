<?php

namespace App\Interfaces\Repositories;

use App\Models\Film;

/**
 * Contrato del repositorio de películas.
 * Toda interacción con Eloquent para films debe ocurrir a través de esta interfaz.
 */
interface FilmRepositoryInterface
{
    /**
     * Busca una película por su ID.
     *
     * @param int $id
     * @return Film|null
     */
    public function findById(int $id): ?Film;

    /**
     * Obtiene todas las películas.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Film>
     */
    public function getAll(): \Illuminate\Database\Eloquent\Collection;

    /**
     * Crea una nueva película en la base de datos.
     *
     * @param array<string, mixed> $data
     * @return Film
     */
    public function create(array $data): Film;
}
