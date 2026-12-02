<?php

namespace Paseo;

use Illuminate\Container\Container;

/**
 * Rutas del proyecto y configuración del build (config.php / config.production.php).
 */
class Sitio
{
    /** Raíz del proyecto (donde están config.php, datos/ y source/). */
    public static function raiz(string $ruta = ''): string
    {
        return dirname(__DIR__) . ($ruta !== '' ? '/' . ltrim($ruta, '/') : '');
    }

    /** Archivo de datos en datos/. */
    public static function datos(string $archivo): string
    {
        return self::raiz('datos/' . $archivo);
    }

    /** Archivo público en source/ (lo que Jigsaw copia tal cual al sitio). */
    public static function publico(string $ruta): string
    {
        return self::raiz('source/' . $ruta);
    }

    public static function config(string $clave, mixed $porDefecto = null): mixed
    {
        $config = Container::getInstance()['config'] ?? [];

        return $config[$clave] ?? $porDefecto;
    }

    public static function produccion(): bool
    {
        return (bool) self::config('production', false);
    }
}
