<?php

return [
    'required'  => "Le champ :attribute est obligatoire.",
    'email'     => "Le champ :attribute doit être une adresse e-mail valide.",
    'unique'    => "La valeur :attribute est déjà utilisée.",
    'confirmed' => "La confirmation ne correspond pas.",
    'min'       => [
        'string'  => "Le champ :attribute doit contenir au moins :min caractères.",
        'numeric' => "La valeur :attribute doit être au moins :min.",
    ],
    'max'       => [
        'string'  => "Le champ :attribute ne doit pas dépasser :max caractères.",
    ],
    'size'      => [
        'string'  => "Le champ :attribute doit contenir exactement :size caractères.",
    ],
    'date'      => "Le champ :attribute doit être une date valide.",
    'in'        => "La valeur :attribute n'est pas valide.",
    'exists'    => "La valeur :attribute n'existe pas.",
    'image'     => "Le fichier doit être une image.",

    'attributes' => [
        'first_name'    => 'prénom',
        'last_name'     => 'nom',
        'email'         => 'e-mail',
        'password'      => 'mot de passe',
        'legal_name'    => 'raison sociale',
        'siret'         => 'SIRET',
        'project_type_id' => 'type de projet',
    ],
];
