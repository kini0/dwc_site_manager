<?php

/**
 * Configuration métier DWC Site Manager.
 * Centralise les valeurs métier pour éviter les magic strings.
 */
return [
    'company' => [
        'name'      => 'Dijon Web Conseil',
        'short'     => 'DWC',
        'support_email' => env('SUPPORT_EMAIL', 'support@dwc-sites.fr'),
    ],

    'tenant' => [
        // V1 mono-tenant : 1. V2 alimenté par stancl/tenancy
        'default_id' => 1,
    ],

    'project_types' => [
        'vitrine'    => 'Site vitrine',
        'dynamique'  => 'Site dynamique',
        'ecommerce'  => 'Site e-commerce',
        'sur_mesure' => 'Site sur-mesure',
    ],

    'limits' => [
        'max_pages_per_project'   => 50,
        'max_contents_per_page'   => 30,
        'max_slides'              => 10,
        'max_upload_size_mb'      => 10,
    ],

    'media' => [
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/svg+xml',
            'application/pdf',
            'image/vnd.adobe.photoshop',
        ],
    ],
];
