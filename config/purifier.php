<?php

return [
    'encoding'      => 'UTF-8',
    'finalize'      => true,
    'ignoreNonStrings' => false,
    'cachePath'     => storage_path('app/purifier'),
    'cacheFileMode' => 0755,
    'settings'      => [
        'default' => [
            'HTML.Doctype'           => 'HTML 4.01 Transitional',
            'HTML.Allowed'           => 'h1,h2,h3,h4,h5,h6,p,b,strong,i,em,u,a[href|title|target],ul,ol,li,blockquote,br,img[src|alt|title|width|height],figure,figcaption,table,thead,tbody,tr,th,td,span[style],div[style]',
            'CSS.AllowedProperties'  => 'color,background-color,text-align,font-weight,font-style,text-decoration',
            'AutoFormat.AutoParagraph' => true,
            'AutoFormat.RemoveEmpty'   => true,
            'URI.AllowedSchemes'     => ['http' => true, 'https' => true, 'mailto' => true],
        ],
    ],
];
