<?php

/*
 * Copia a source/ los archivos públicos que el sitio enlaza, desde la carpeta que se usaba en El Pionero
 * (public/cuidemos_el_paseo/) o desde otra con la misma estructura. Solo copia lo que nombran los datos:
 * nunca las solicitudes de Transparencia ni el ORD_4614.pdf original (traen el correo del solicitante).
 *
 *   php scripts/copiar-archivos.php ../elpionero/public/cuidemos_el_paseo
 *   php scripts/copiar-archivos.php ../elpionero/public/cuidemos_el_paseo --simular
 *
 * Origen → destino:  documentos/* → archivos/documentos/*,  galeria/web/* → archivos/galeria/*,
 *                    drone/banner/* → archivos/banner/*.  El logo se toma de source/ y no se copia.
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/archivos.php';

use Paseo\Sitio;

$origen = rtrim($argv[1] ?? '', '/');
$simular = in_array('--simular', $argv, true);
if ($origen === '' || ! is_dir($origen)) {
    fwrite(STDERR, "Uso: php scripts/copiar-archivos.php <carpeta cuidemos_el_paseo> [--simular]\n");
    exit(2);
}

$mapa = ['archivos/documentos/' => 'documentos/', 'archivos/galeria/' => 'galeria/web/', 'archivos/banner/' => 'drone/banner/'];
$copiados = $iguales = 0;
$faltan = [];

foreach (archivosEnlazados() as $destino) {
    if (esProhibido($destino)) {
        fwrite(STDERR, "PROHIBIDO (datos personales), no se copia: $destino\n");
        exit(1);
    }
    $prefijo = collect(array_keys($mapa))->first(fn ($p) => str_starts_with($destino, $p));
    if ($prefijo === null) {
        continue; // el logo vive en source/
    }
    $desde = $origen . '/' . $mapa[$prefijo] . substr($destino, strlen($prefijo));
    $hacia = Sitio::publico($destino);

    if (! is_file($desde)) {
        $faltan[] = $desde;
        continue;
    }
    if (is_file($hacia) && filesize($hacia) === filesize($desde) && md5_file($hacia) === md5_file($desde)) {
        $iguales++;
        continue;
    }
    echo ($simular ? '[simular] ' : '') . "copia  $destino\n";
    if (! $simular) {
        @mkdir(dirname($hacia), 0775, true);
        copy($desde, $hacia) or exit("No se pudo copiar $desde\n");
    }
    $copiados++;
}

echo "\n$copiados copiados, $iguales ya estaban iguales.\n";
if ($faltan) {
    echo count($faltan) . " no están en el origen:\n  " . implode("\n  ", $faltan) . "\n";
    exit(1);
}
