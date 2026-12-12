<?php

namespace Paseo;

/**
 * Índice del buscador del sitio (source/buscar.blade.json → /buscar.json; la ventana está en
 * source/_partials/buscador.blade.php). Si se agrega un tipo de dato al sitio, se suma aquí.
 *
 * Cada entrada: k = tipo, n = título, m = línea de datos, x = texto (para buscar y para el extracto),
 * u = enlace (siempre a un ancla que existe; scripts/verificar.php lo revisa), y opcionales
 * a = palabras extra que solo sirven para encontrarla, img = miniatura.
 */
class Buscador
{
    /** Tipos, en el orden en que se muestran a igual puntaje (el JS usa las mismas claves). */
    public const TIPOS = [
        'institucion' => 'Institución',
        'concepto' => 'Concepto',
        'documento' => 'Documento',
        'fecha' => 'Fecha',
        'lugar' => 'Lugar',
        'idea' => 'Idea',
        'opinion' => 'Opinión',
        'foto' => 'Foto',
    ];

    private const MESES = [
        'ene' => 'enero', 'feb' => 'febrero', 'mar' => 'marzo', 'abr' => 'abril', 'may' => 'mayo', 'jun' => 'junio',
        'jul' => 'julio', 'ago' => 'agosto', 'sep' => 'septiembre', 'oct' => 'octubre', 'nov' => 'noviembre', 'dic' => 'diciembre',
    ];

    public static function indice(): array
    {
        return array_values(array_merge(
            self::glosario(),
            self::documentos(),
            self::fechas(),
            self::lugares(),
            self::ideas(),
            self::columnas(),
            self::fotos(),
        ));
    }

    private static function glosario(): array
    {
        return array_map(fn ($t) => self::entrada(
            $t['categoria'] === 'instituciones' ? 'institucion' : 'concepto',
            $t['termino'],
            'Glosario · ' . Glosario::CATEGORIAS[$t['categoria']],
            [$t['corto'], $t['largo'], $t['ejemplo'] ?? null],
            route('paseo.documentos') . '#g-' . $t['id'],
        ), Glosario::todos());
    }

    private static function documentos(): array
    {
        $carpetas = array_column(Documentos::carpetas(), 'titulo', 'id');
        $titulos = fn (?array $lista) => array_column($lista ?? [], 'titulo');

        return array_values(array_map(fn ($d) => self::entrada(
            'documento',
            $d['titulo'],
            implode(' · ', array_filter([$d['tipo'], $d['fecha'], $d['emisor']])),
            [
                $d['que_es'], ...$d['puntos'] ?? [], $d['para_el_paseo'] ?? null, $d['origen'] ?? null, $d['ojo'] ?? null,
                ...array_column($d['citas'] ?? [], 'texto'), $d['estado'] ?? null, ...$d['pedido'] ?? [],
                $d['respuesta'] ?? null, $d['nota'] ?? null, $d['imagen']['pie'] ?? null,
                ...array_map(fn ($l) => trim("{$l['codigo']} {$l['tramo']} {$l['titulo']}"), $d['laminas'] ?? []),
                ...$titulos($d['anexos'] ?? null), ...$titulos($d['tambien'] ?? null),
            ],
            route('paseo.documentos') . '#doc-' . $d['id'],
            [$carpetas[$d['carpeta']], self::meses($d['fecha'])],
        ), Documentos::todos()));
    }

    /** Hitos de los documentos y eventos del cronograma de la portada. */
    private static function fechas(): array
    {
        $hitos = array_map(function ($h) {
            $doc = Documentos::porId($h['doc']);

            return self::entrada(
                'fecha',
                $h['texto'],
                $h['etiqueta'] . ' · ' . $doc['titulo'],
                [],
                route('paseo.documentos') . '#doc-' . $h['doc'],
                [self::meses($h['etiqueta'])],
            );
        }, Documentos::hitos());

        $eventos = array_map(fn ($e) => self::entrada(
            'fecha',
            $e['titulo'],
            $e['cuando'] . ' · ' . Cronograma::TIPOS[$e['tipo']],
            [$e['texto']],
            route('paseo.index') . '#ev-' . $e['id'],
            [self::meses($e['cuando']), $e['anio'], ...array_column($e['fuentes'], 'texto')],
        ), Cronograma::todos());

        return array_merge($eventos, $hitos);
    }

    private static function lugares(): array
    {
        return array_map(fn ($z) => self::entrada(
            'lugar',
            $z['nombre'],
            $z['corto'],
            [
                $z['dueno'] ?? null, $z['decide'] ?? null, $z['cuida'] ?? null, $z['no_sabemos'] ?? null,
                $z['texto'] ?? null, $z['trazado'] ?? null,
                ...array_map(fn ($f) => $f['cita'] ?? $f['nota'] ?? null, $z['fuentes'] ?? []),
            ],
            route('paseo.mapa') . '#zona-' . $z['id'],
        ), datos('mapa.php')['zonas']);
    }

    /** Principios del manifiesto y razones de la propuesta. */
    private static function ideas(): array
    {
        $principios = array_map(fn ($p) => self::entrada(
            'idea',
            $p['titulo'],
            'Manifiesto · principio',
            [$p['texto'], 'En vez de: ' . $p['en_vez_de'], $p['mas']['texto'] ?? null],
            route('paseo.manifiesto') . '#p-' . $p['id'],
        ), datos('manifiesto.php'));

        $razones = array_map(fn ($r) => self::entrada(
            'idea',
            $r['titulo'],
            'Propuesta · razón',
            [$r['idea'], $r['por_que'] ?? null, ...array_column($r['citas'] ?? [], 'texto')],
            route('paseo.propuesta') . '#r-' . $r['id'],
        ), datos('propuesta.php'));

        return array_merge($principios, $razones);
    }

    private static function columnas(): array
    {
        return array_map(fn ($c) => self::entrada(
            'opinion',
            $c['titulo'],
            'Columna · ' . $c['autor'] . ' · ' . Opinion::fecha($c),
            $c['parrafos'],
            route('paseo.columna', $c['id']) . '#columna',
            [$c['sobre_autor'] ?? null],
        ), Opinion::todas());
    }

    /** Salas de la galería y cada foto o video. */
    private static function fotos(): array
    {
        $galeria = Galeria::preparar();

        $salas = array_map(fn ($s) => self::entrada(
            'foto',
            $s['titulo'],
            'Galería · sala ' . $s['num'] . (isset($s['periodo']) ? ' · ' . $s['periodo'] : ''),
            [$s['texto'] ?? null],
            route('paseo.galeria') . '#' . $s['id'],
            [$s['corto'] ?? null],
        ), $galeria['salas']);

        $fotos = $galeria['todas']->map(fn ($f) => self::entrada(
            'foto',
            $f['t'],
            ($f['video'] ? 'Video' : 'Foto') . ' · ' . $f['fecha']->isoFormat('D [de] MMMM [de] YYYY') . ' · ' . $f['sala'],
            [$f['d'] ?? null],
            route('paseo.galeria') . '#foto-' . $f['nombre'],
        ) + ['img' => $f['src']])->all();

        return array_merge($salas, $fotos);
    }

    /**
     * @param  array<?string>  $textos  párrafos con marcas del glosario (se pasan a texto plano)
     * @param  array<?string>  $extra  palabras que solo sirven para encontrar la entrada
     */
    private static function entrada(string $tipo, string $titulo, string $meta, array $textos, string $url, array $extra = []): array
    {
        $crudo = implode(' ', array_filter($textos));
        $terminos = array_map(fn ($id) => Glosario::porId($id)['termino'] ?? null, array_unique(Glosario::marcas($crudo)));
        $a = implode(' ', array_filter([...$extra, ...$terminos]));

        return array_filter([
            'k' => $tipo,
            'n' => Glosario::plano($titulo),
            'm' => Glosario::plano($meta),
            'x' => Glosario::plano(implode(' ', array_map('trim', array_filter($textos)))),
            'u' => $url,
            'a' => $a !== '' ? Glosario::plano($a) : null,
        ], fn ($v) => $v !== null && $v !== '');
    }

    /** Nombres completos de los meses abreviados en una fecha («17 jul 2026» → «julio»), para buscar «julio 2026». */
    private static function meses(string $fecha): string
    {
        preg_match_all('/\b(' . implode('|', array_keys(self::MESES)) . ')\b/iu', $fecha, $m);

        return implode(' ', array_unique(array_map(fn ($x) => self::MESES[mb_strtolower($x)], $m[1])));
    }
}
