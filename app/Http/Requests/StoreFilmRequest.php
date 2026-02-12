<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request de validación para crear una nueva película.
 * Valida los datos en formato API (claves en español).
 */
class StoreFilmRequest extends FormRequest
{
    /**
     * Indica si el usuario está autorizado para realizar la petición.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para el registro de una película.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'codigo_episodio' => ['required', 'integer', 'min:1'],
            'sinopsis' => ['required', 'string'],
            'director' => ['required', 'string', 'max:255'],
            'productor' => ['required', 'string', 'max:255'],
            'fecha_lanzamiento' => ['required', 'date'],
            'personajes' => ['nullable', 'array'],
            'personajes.*' => ['string', 'url'],
            'planetas' => ['nullable', 'array'],
            'planetas.*' => ['string', 'url'],
            'naves_estelares' => ['nullable', 'array'],
            'naves_estelares.*' => ['string', 'url'],
            'vehiculos' => ['nullable', 'array'],
            'vehiculos.*' => ['string', 'url'],
            'especies' => ['nullable', 'array'],
            'especies.*' => ['string', 'url'],
            'enlace' => ['required', 'string', 'url'],
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'codigo_episodio.required' => 'El código de episodio es obligatorio.',
            'sinopsis.required' => 'La sinopsis es obligatoria.',
            'director.required' => 'El director es obligatorio.',
            'productor.required' => 'El productor es obligatorio.',
            'fecha_lanzamiento.required' => 'La fecha de lanzamiento es obligatoria.',
            'enlace.required' => 'El enlace es obligatorio.',
        ];
    }
}
