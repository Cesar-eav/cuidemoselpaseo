<?php

return [
    'production' => false,
    // Vacío en local: los enlaces quedan relativos a la raíz (/documentos, /archivos/...)
    'baseUrl' => '',
    'title' => 'Cuidemos el Paseo Wheelwright',
    // Microsoft Clarity del Paseo (solo se carga en el build de producción)
    'clarity' => 'z1clr1kyrz',
    // Enlaces al especial de la revista: route('revista.show', slug) → {elPioneroUrl}/revista/{slug}
    'elPioneroUrl' => 'https://elpionerodevalpo.cl',
    // Jigsaw genera /documentos/index.html, servido por Netlify como /documentos
    'pretty' => true,
    // Una página por columna de datos/opinion.php: /opinion/{id}
    'collections' => [
        'opinion' => [
            'extends' => '_layouts.columna',
            'path' => 'opinion/{filename}',
            'items' => fn () => \Paseo\Opinion::paginas(),
        ],
    ],
];
