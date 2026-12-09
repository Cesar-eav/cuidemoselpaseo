<?php

namespace Paseo;

use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Galería del Paseo: los textos están en datos/galeria.php y la fecha sale del nombre de cada foto.
 * Las imágenes son source/archivos/galeria/<nombre>-800.webp y -1800.webp; los videos, <nombre>.mp4.
 */
class Galeria
{
    public const CARPETA = 'archivos/galeria/';

    /** @return array{salas: array, todas: Collection} */
    public static function preparar(): array
    {
        $salas = require Sitio::datos('galeria.php');
        $web = self::CARPETA;

        $todas = collect($salas)->flatMap(function ($sala) use ($web) {
            return array_map(function ($foto) use ($sala, $web) {
                $nombre = pathinfo($foto['f'], PATHINFO_FILENAME);
                // AAAAMMDD_HHMMSS, con o sin prefijo IMG_
                preg_match('/(\d{8})_(\d{6})/', $nombre, $m);
                [$w, $h] = @getimagesize(Sitio::publico($web . $nombre . '-800.webp')) ?: [800, 600];

                return $foto + [
                    'nombre' => $nombre, // ancla #foto-{nombre} en /galeria (la usa el buscador)
                    'fecha' => Carbon::createFromFormat('YmdHis', $m[1] . $m[2])->locale('es'),
                    'src' => asset($web . $nombre . '-800.webp'),
                    'src2' => asset($web . $nombre . '-1800.webp'),
                    'w' => $w,
                    'h' => $h,
                    'sn' => $sala['num'],
                    'sala' => $sala['titulo'],
                    // Videos: los webp son el póster y el video va en <nombre>.mp4
                    'video' => str_ends_with($foto['f'], '.mp4') ? asset($web . $nombre . '.mp4') : null,
                ];
            }, $sala['fotos']);
        })
            // Numeración global en orden cronológico, la que recorre el visor
            ->sortBy('fecha')->values()
            ->map(fn ($foto, $i) => $foto + ['i' => $i])
            ->keyBy('f');

        foreach ($salas as $s => $sala) {
            $salas[$s]['fotos'] = array_map(fn ($foto) => $todas[$foto['f']], $sala['fotos']);
            // Fecha de apertura de la etapa: la de su primera foto
            $salas[$s]['apertura'] = collect($salas[$s]['fotos'])->min('fecha');
            if (isset($sala['diptico'])) {
                $salas[$s]['diptico']['a'] = $todas[$sala['diptico']['a']];
                $salas[$s]['diptico']['b'] = $todas[$sala['diptico']['b']];
            }
        }

        return ['salas' => $salas, 'todas' => $todas->values()];
    }

    /** Nombres base (sin extensión) de todas las piezas, para copiar y verificar archivos. */
    public static function nombres(): array
    {
        $nombres = [];
        foreach (require Sitio::datos('galeria.php') as $sala) {
            foreach ($sala['fotos'] as $foto) {
                $nombres[pathinfo($foto['f'], PATHINFO_FILENAME)] = str_ends_with($foto['f'], '.mp4');
            }
        }

        return $nombres;
    }
}
