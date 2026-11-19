<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'integer' => 'El campo :attribute debe ser un numero entero.',
    'numeric' => 'El campo :attribute debe ser un numero.',
    'digits' => 'El campo :attribute debe tener :digits digitos.',
    'email' => 'El campo :attribute debe ser un correo valido.',
    'date' => 'El campo :attribute debe ser una fecha valida.',
    'after' => 'El campo :attribute debe ser una fecha posterior a :date.',
    'after_or_equal' => 'El campo :attribute debe ser una fecha igual o posterior a :date.',
    'before' => 'El campo :attribute debe ser una fecha anterior a :date.',
    'array' => 'El campo :attribute no tiene un formato valido.',
    'exists' => 'El valor elegido en :attribute no existe.',
    'in' => 'El valor elegido en :attribute no es valido.',
    'unique' => 'El :attribute ya esta registrado.',
    'confirmed' => 'La confirmacion de :attribute no coincide.',
    'current_password' => 'La contrasena actual no es correcta.',
    'lowercase' => 'El campo :attribute debe estar en minusculas.',
    'password' => [
        'letters' => 'La :attribute debe tener al menos una letra.',
        'mixed' => 'La :attribute debe tener al menos una mayuscula y una minuscula.',
        'numbers' => 'La :attribute debe tener al menos un numero.',
        'symbols' => 'La :attribute debe tener al menos un simbolo.',
        'uncompromised' => 'Esa :attribute aparece en filtraciones de datos. Elige otra.',
    ],

    'max' => [
        'string' => 'El campo :attribute no debe superar :max caracteres.',
        'numeric' => 'El campo :attribute no debe ser mayor a :max.',
        'array' => 'El campo :attribute no debe tener mas de :max elementos.',
        'file' => 'El archivo :attribute no debe pesar mas de :max KB.',
    ],

    'min' => [
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'array' => 'El campo :attribute debe tener al menos :min elementos.',
        'file' => 'El archivo :attribute debe pesar al menos :min KB.',
    ],

    // mensajes para reglas que comparan con hoy
    'custom' => [
        'fecha_nacimiento' => [
            'before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ],
        'fecha_actividad' => [
            'after' => 'La fecha de la actividad debe ser posterior a hoy.',
        ],
        'plazo_postulacion' => [
            'after_or_equal' => 'El plazo de postulacion no puede ser una fecha pasada.',
        ],
    ],

    // nombres que se muestran en lugar del nombre del campo
    'attributes' => [
        'name' => 'nombre',
        'email' => 'correo',
        'password' => 'contrasena',
        'telefono' => 'telefono',
        'fecha_nacimiento' => 'fecha de nacimiento',
        'biografia' => 'biografia',
        'actividad' => 'actividad',
        'descripcion' => 'descripcion',
        'fecha_actividad' => 'fecha de la actividad',
        'ubicacion' => 'ubicacion',
        'cupos' => 'cupos',
        'plazo_postulacion' => 'plazo de postulacion',
        'perfil_requerido' => 'perfil requerido',
        'estado' => 'estado',
        'habilidades.*' => 'habilidades',
        'nombre' => 'nombre',
        'ruc' => 'RUC',
        'correo_contacto' => 'correo de contacto',
        'organizacion_id' => 'organizacion',
        'cargo' => 'cargo',
        'intereses.*' => 'intereses',
    ],
];