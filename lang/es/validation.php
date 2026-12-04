<?php

// Mensajes de validación en español. Solo están las reglas que usa la aplicación.
return [
    'accepted' => 'Debes aceptar :attribute.',
    'after' => ':Attribute debe ser una fecha posterior a :date.',
    'after_or_equal' => ':Attribute debe ser una fecha igual o posterior a :date.',
    'between' => [
        'numeric' => ':Attribute debe estar entre :min y :max.',
    ],
    'boolean' => ':Attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => ':Attribute no es una fecha válida.',
    'email' => ':Attribute debe ser un correo electrónico válido.',
    'in' => ':Attribute no es válido.',
    'integer' => ':Attribute debe ser un número entero.',
    'max' => [
        'numeric' => ':Attribute no puede ser mayor que :max.',
        'string' => ':Attribute no puede tener más de :max caracteres.',
    ],
    'min' => [
        'numeric' => ':Attribute debe ser al menos :min.',
        'string' => ':Attribute debe tener al menos :min caracteres.',
    ],
    'password' => [
        'letters' => ':Attribute debe tener al menos una letra.',
        'numbers' => ':Attribute debe tener al menos un número.',
    ],
    'regex' => 'El formato de :attribute no es válido.',
    'required' => ':Attribute es obligatorio.',
    'string' => ':Attribute debe ser un texto.',
    'unique' => ':Attribute ya está en uso.',

    'attributes' => [
        'name' => 'el nombre',
        'email' => 'el correo',
        'password' => 'la contraseña',
        'ciudad' => 'la ciudad',
        'titulo' => 'el título',
        'autor' => 'el autor',
        'isbn' => 'el ISBN',
        'genero' => 'el género',
        'anio' => 'el año',
        'sinopsis' => 'la sinopsis',
        'fecha_inicio' => 'la fecha de inicio',
        'fecha_fin' => 'la fecha de fin',
        'mensaje' => 'el mensaje',
        'texto' => 'el comentario',
        'valoracion' => 'la valoración',
        'role' => 'el rol',
        'estado' => 'el estado',
    ],
];
