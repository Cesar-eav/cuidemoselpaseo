<?php

/*
 * Lista de archivos públicos que el sitio enlaza, relativos a source/. La usan copiar-archivos.php y verificar.php.
 * - Documentos: todo valor 'archivo' en datos/documentos.php y datos/mapa.php (relativo a archivos/documentos/).
 * - Galería: <nombre>-800.webp y -1800.webp de cada pieza de datos/galeria.php, más <nombre>.mp4 si es video.
 * - Banner: las fotos de dron fondo-1..10 (escritorio y móvil) que usan los encabezados.
 */

use Paseo\Documentos;
use Paseo\Galeria;
use Paseo\Sitio;

/** Archivos que NUNCA se publican: traen datos personales (ver README, «Transparencia»). */
// Originales con el correo del solicitante: solo se publican sus copias '-publico' (correo tapado).
const ARCHIVOS_PROHIBIDOS = [
    '/Solicitud_/i',
    '/(^|\/)ORD_4614\.pdf$/i',
    '/(^|\/)83(-1)?\.pdf$/i',
    '/Ord\. DOP N° 1061/iu',
    '/Carta SEP N°411/iu',
];

function archivosEnlazados(): array
{
    $archivos = [];
    $recoger = function ($valor) use (&$recoger, &$archivos) {
        if (! is_array($valor)) {
            return;
        }
        foreach ($valor as $clave => $v) {
            if ($clave === 'archivo' && is_string($v) && $v !== '') {
                $archivos[] = Documentos::CARPETA . $v;
            } else {
                $recoger($v);
            }
        }
    };
    $recoger(require Sitio::datos('documentos.php'));
    $recoger(require Sitio::datos('mapa.php'));

    foreach (Galeria::nombres() as $nombre => $esVideo) {
        $archivos[] = Galeria::CARPETA . $nombre . '-800.webp';
        $archivos[] = Galeria::CARPETA . $nombre . '-1800.webp';
        if ($esVideo) {
            $archivos[] = Galeria::CARPETA . $nombre . '.mp4';
        }
    }

    for ($i = 1; $i <= 10; $i++) {
        $archivos[] = "archivos/banner/fondo-$i.webp";
        $archivos[] = "archivos/banner/fondo-$i-movil.webp";
    }
    $archivos[] = 'logo-cuidemoselpaseo.png';
    $archivos[] = 'logo-cuidemoselpaseo-192.png';
    $archivos[] = 'og-cuidemoselpaseo.jpg';

    return array_values(array_unique($archivos));
}

function esProhibido(string $ruta): bool
{
    foreach (ARCHIVOS_PROHIBIDOS as $patron) {
        if (preg_match($patron, $ruta)) {
            return true;
        }
    }

    return false;
}
