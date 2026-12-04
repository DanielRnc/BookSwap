<?php

namespace App\Http\Requests;

use App\Models\Libro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación en servidor del formulario de libros (crear y editar).
 */
class LibroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $libro = $this->route('libro');

        return [
            'titulo' => ['required', 'string', 'min:2', 'max:200'],
            'autor' => ['required', 'string', 'min:2', 'max:150'],
            'isbn' => [
                'nullable', 'string', 'regex:/^[0-9\-]{10,17}$/',
                Rule::unique('libros', 'isbn')->ignore($libro?->id),
            ],
            'genero' => ['required', Rule::in(Libro::GENEROS)],
            'anio' => ['nullable', 'integer', 'min:1450', 'max:'.date('Y')],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'isbn.regex' => 'El ISBN solo puede tener números y guiones, entre 10 y 17 caracteres.',
            'isbn.unique' => 'Ya hay un libro con ese ISBN.',
        ];
    }
}
