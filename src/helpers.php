<?php

/*
 * Helpers con los mismos nombres que en Laravel, para que las vistas copiadas desde El Pionero
 * (resources/views/paseo) funcionen sin cambios: route('paseo.documentos'), asset('archivos/...').
 * url() lo trae Jigsaw: antepone baseUrl (vacío en local, el dominio en config.production.php).
 */

use Paseo\Sitio;

if (! function_exists('route')) {
    function route(string $nombre, ?string $parametro = null): string
    {
        return match ($nombre) {
            'paseo.index' => url('/'),
            'paseo.manifiesto', 'paseo.documentos', 'paseo.propuesta', 'paseo.mapa', 'paseo.galeria', 'paseo.opinion' => url(substr($nombre, 6)),
            'paseo.columna' => url('opinion/' . $parametro),
            // El formulario de contacto lo atiende la Netlify Function netlify/functions/contacto.mjs
            'paseo.contacto' => '/api/contacto',
            'revista.show' => rtrim(Sitio::config('elPioneroUrl'), '/') . '/revista/' . $parametro,
            default => throw new InvalidArgumentException("Ruta desconocida: {$nombre}"),
        };
    }
}

if (! function_exists('asset')) {
    function asset(string $ruta): string
    {
        return url($ruta);
    }
}

if (! function_exists('datos')) {
    /** Lee un archivo de datos/ (paseo-*.php en El Pionero). */
    function datos(string $archivo): mixed
    {
        return require Sitio::datos($archivo);
    }
}
