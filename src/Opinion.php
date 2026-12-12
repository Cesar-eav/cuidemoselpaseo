<?php

namespace Paseo;

use Carbon\Carbon;

/**
 * Columnas de opinión (datos/opinion.php): la lista está en /opinion y cada una en /opinion/{id}.
 */
class Opinion
{
    /** Largo aproximado del adelanto que se muestra en las tarjetas, en la descripción de la página y al compartir. */
    private const ADELANTO = 220;

    private static ?array $columnas = null;

    /** @return list<array> de la más nueva a la más antigua */
    public static function todas(): array
    {
        if (self::$columnas === null) {
            $columnas = require Sitio::datos('opinion.php');
            usort($columnas, fn ($a, $b) => $b['publicada'] <=> $a['publicada']);
            self::$columnas = array_map(fn ($c) => $c + ['parrafos' => self::parrafos($c['texto'])], $columnas);
        }

        return self::$columnas;
    }

    public static function porId(string $id): ?array
    {
        foreach (self::todas() as $c) {
            if ($c['id'] === $id) {
                return $c;
            }
        }

        return null;
    }

    /** Elementos de la colección «opinion» de config.php: una página por columna. */
    public static function paginas(): array
    {
        return array_map(fn ($c) => ['filename' => $c['id'], 'columna' => $c['id']], self::todas());
    }

    /** Comienzo de la columna, en texto plano y cortado al final de una palabra. */
    public static function adelanto(array $columna): string
    {
        $texto = Glosario::plano($columna['parrafos'][0]);
        if (mb_strlen($texto) <= self::ADELANTO) {
            return $texto;
        }

        return rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($texto, 0, self::ADELANTO)), ' ,.;:') . '…';
    }

    /** «12 de diciembre de 2026»: fecha de publicación de una columna o de su nota. */
    public static function fecha(array $columna): string
    {
        return Carbon::parse($columna['publicada'] ?? $columna['fecha'])->locale('es')->isoFormat('D [de] MMMM [de] YYYY');
    }

    /** Foto de la columna: una pieza de la galería, con su descripción y su tamaño. */
    public static function foto(array $columna): ?array
    {
        return Galeria::preparar()['todas']->firstWhere('nombre', $columna['foto']);
    }

    /** Imagen para compartir: la propia de la columna o, si no tiene, su foto en tamaño chico (la grande pesa demasiado). */
    public static function imagen(array $columna): string
    {
        $propia = "archivos/opinion/{$columna['id']}.jpg";

        return is_file(Sitio::publico($propia)) ? asset($propia) : self::foto($columna)['src'];
    }

    /** @return list<string> */
    private static function parrafos(string $texto): array
    {
        return preg_split('/\R\s*\R/u', trim($texto));
    }
}
