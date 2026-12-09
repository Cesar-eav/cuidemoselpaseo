<?php

namespace Paseo;

use Illuminate\Support\HtmlString;

/**
 * Cronograma de la portada (datos/cronograma.php): eventos agrupados por año, con sus fuentes.
 */
class Cronograma
{
    /** Tipos de evento (los filtros de la portada usan estas claves en data-t). */
    public const TIPOS = [
        'obra' => 'Paseo y obras',
        'mar' => 'Marejadas y daños',
        'ciu' => 'Ciudadanía',
    ];

    private static ?array $eventos = null;

    public static function todos(): array
    {
        return self::$eventos ??= require Sitio::datos('cronograma.php');
    }

    /** @return array<string, array> eventos agrupados por 'anio', en el orden del archivo */
    public static function porAnio(): array
    {
        $grupos = [];
        foreach (self::todos() as $e) {
            $grupos[$e['anio']][] = $e;
        }

        return $grupos;
    }

    /** Contenido de <p class="src">: «Fuente(s): » y los enlaces separados por « · », más el enlace 'ver'. */
    public static function fuentesHtml(array $evento): HtmlString
    {
        $enlace = fn (array $f) => '<a href="' . e(self::urlFuente($f)) . '"'
            . (isset($f['url']) ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . e($f['texto']) . '</a>';
        $enlaces = array_map($enlace, $evento['fuentes']);
        if (isset($evento['ver'])) {
            $enlaces[] = $enlace($evento['ver']);
        }

        return new HtmlString((count($evento['fuentes']) > 1 ? 'Fuentes' : 'Fuente') . ': ' . implode(' · ', $enlaces));
    }

    /** URL de una fuente (o del enlace 'ver'): externa, ficha o carpeta de /documentos, página del Paseo o revista. */
    public static function urlFuente(array $f): string
    {
        return match (true) {
            isset($f['url']) => $f['url'],
            isset($f['doc']) => route('paseo.documentos') . '#doc-' . $f['doc'],
            isset($f['carpeta']) => route('paseo.documentos') . '#carpeta-' . $f['carpeta'],
            isset($f['revista']) => route('revista.show', $f['revista']),
            isset($f['ruta']) => route($f['ruta']) . (isset($f['ancla']) ? '#' . $f['ancla'] : ''),
        };
    }
}
