<?php

/*
 * Revisión del sitio después de compilar (reemplaza los tests Paseo* que había en El Pionero).
 * Si algo falla, termina con código 1 y Netlify no publica el build.
 *
 *   vendor/bin/jigsaw build && php scripts/verificar.php build_local
 *   (en Netlify: php scripts/verificar.php build_production, ver netlify.toml)
 */

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/archivos.php';

use Paseo\Buscador;
use Paseo\Cronograma;
use Paseo\Documentos;
use Paseo\Glosario;
use Paseo\Opinion;
use Paseo\Sitio;

$build = rtrim($argv[1] ?? 'build_local', '/');
if (! is_dir($build)) {
    fwrite(STDERR, "No existe la carpeta del build: {$build}. Compila primero con vendor/bin/jigsaw build.\n");
    exit(2);
}

$errores = [];
$revisar = function (bool $ok, string $mensaje) use (&$errores) {
    if (! $ok) {
        $errores[] = $mensaje;
    }
};

// ── Datos ────────────────────────────────────────────────────────────────────────────────────────

// Glosario: ids únicos, categorías válidas, definición corta
$terminos = require Sitio::datos('glosario.php');
$ids = array_column($terminos, 'id');
$revisar(count($ids) === count(array_unique($ids)), 'Hay ids repetidos en datos/glosario.php');
foreach ($terminos as $t) {
    $revisar(isset(Glosario::CATEGORIAS[$t['categoria']]), "Glosario: categoría inválida en «{$t['id']}»");
    $revisar(! empty($t['corto']), "Glosario: «{$t['id']}» no tiene definición corta");
}

// Marcas [[id]] de todos los archivos de datos (solo en los textos, no en los comentarios que las explican)
$soloTextos = fn (string $php) => implode("\n", array_map(
    fn ($t) => $t[1],
    array_filter(token_get_all($php), fn ($t) => is_array($t) && $t[0] === T_CONSTANT_ENCAPSED_STRING)
));
foreach (glob(Sitio::datos('*.php')) as $archivo) {
    foreach (Glosario::marcas($soloTextos(file_get_contents($archivo))) as $id) {
        $revisar(Glosario::existe($id), 'La marca [[' . $id . ']] de datos/' . basename($archivo) . ' no está en datos/glosario.php');
    }
}

// Mapa: cada zona con su geometría y datos válidos; fuentes que apuntan a documentos existentes
$mapa = require Sitio::datos('mapa.php');
$geojson = json_decode(file_get_contents(Sitio::datos('mapa.geojson')), true, flags: JSON_THROW_ON_ERROR);
$zonas = array_column($mapa['zonas'], 'id');
$geo = array_map(fn ($f) => $f['properties']['id'], $geojson['features']);
sort($zonas);
sort($geo);
$revisar($zonas === $geo, 'datos/mapa.php y datos/mapa.geojson no tienen las mismas zonas');
foreach ($mapa['zonas'] as $z) {
    $revisar(in_array($z['grupo'], ['epv', 'fisco', 'nadie', 'referencia'], true), "Mapa: grupo inválido en {$z['id']}");
    $revisar(in_array($z['certeza'], ['documento', 'deduccion', 'sin_info'], true), "Mapa: certeza inválida en {$z['id']}");
    [$lat, $lon] = $z['punto'];
    $revisar($lat > -33.05 && $lat < -33.02 && $lon > -71.62 && $lon < -71.58, "Mapa: punto fuera del borde en {$z['id']}");
    $revisar(! empty($z['fuentes']), "Mapa: la zona {$z['id']} no tiene fuentes");
    foreach ($z['fuentes'] as $f) {
        if (isset($f['url'])) {
            $revisar(str_starts_with($f['url'], 'https://'), "Mapa: {$z['id']} tiene una fuente externa sin https");
            continue;
        }
        $doc = Documentos::porId($f['doc']);
        $revisar($doc !== null, "Mapa: la zona {$z['id']} cita un documento que no existe: {$f['doc']}");
        if ($doc && isset($f['pagina'], $doc['paginas'])) {
            $revisar($f['pagina'] <= $doc['paginas'], "Mapa: {$z['id']} cita una página fuera de {$f['doc']}");
        }
        $revisar(isset($f['cita']) || isset($f['nota']), "Mapa: la fuente {$f['doc']} de {$z['id']} no tiene cita ni nota");
    }
}

// Propuesta: cada cita apunta a un documento con archivo
foreach (require Sitio::datos('propuesta.php') as $p) {
    foreach ($p['citas'] ?? [] as $c) {
        $doc = Documentos::porId($c['doc']);
        $revisar($doc !== null && ! empty($doc['archivo']), "Propuesta: «{$p['id']}» cita un documento sin PDF: {$c['doc']}");
    }
}

// Cronograma de la portada: ids únicos, tipo válido, fuentes con un solo destino que existe
$eventos = Cronograma::todos();
$ids = array_column($eventos, 'id');
$revisar(count($ids) === count(array_unique($ids)), 'Hay ids repetidos en datos/cronograma.php');
foreach ($eventos as $e) {
    $revisar((bool) preg_match('/^[a-z0-9-]+$/', $e['id']), "Cronograma: id inválido «{$e['id']}»");
    $revisar(isset(Cronograma::TIPOS[$e['tipo']]), "Cronograma: tipo inválido en {$e['id']}");
    $revisar(! empty($e['fuentes']), "Cronograma: {$e['id']} no tiene fuentes");
    foreach ([...$e['fuentes'], ...(isset($e['ver']) ? [$e['ver']] : [])] as $f) {
        $destinos = array_intersect_key($f, array_flip(['url', 'doc', 'carpeta', 'ruta', 'revista']));
        $revisar(count($destinos) === 1 && ! empty($f['texto']), "Cronograma: una fuente de {$e['id']} necesita texto y un solo destino");
        if (isset($f['url'])) {
            $revisar(str_starts_with($f['url'], 'https://'), "Cronograma: {$e['id']} tiene una fuente externa sin https");
        }
        if (isset($f['doc'])) {
            $revisar(Documentos::porId($f['doc']) !== null, "Cronograma: {$e['id']} cita un documento que no existe: {$f['doc']}");
        }
    }
}

// Columnas de opinión: ids únicos, fecha válida y foto de la galería
$columnas = Opinion::todas();
$ids = array_column($columnas, 'id');
$revisar(count($ids) === count(array_unique($ids)), 'Hay ids repetidos en datos/opinion.php');
$fotos = \Paseo\Galeria::nombres();
foreach ($columnas as $c) {
    $revisar((bool) preg_match('/^[a-z0-9-]+$/', $c['id']), "Opinión: id inválido «{$c['id']}»");
    $revisar(! empty($c['titulo']) && ! empty($c['autor']) && $c['parrafos'][0] !== '', "Opinión: a «{$c['id']}» le falta título, autor o texto");
    $revisar((bool) preg_match('/^(\d{4})-(\d\d)-(\d\d)$/', $c['publicada'], $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]), "Opinión: fecha inválida en «{$c['id']}»");
    $revisar(isset($fotos[$c['foto']]), "Opinión: la foto de «{$c['id']}» no está en datos/galeria.php");
}

// Archivos enlazados por los datos: existen y ninguno trae datos personales
foreach (archivosEnlazados() as $ruta) {
    $revisar(! esProhibido($ruta), "Archivo con datos personales enlazado en los datos: {$ruta}");
    $revisar(is_file(Sitio::publico($ruta)), "Falta el archivo source/{$ruta} (php scripts/copiar-archivos.php <origen>)");
}
$revisar(Documentos::porId('ord-4614')['archivo'] === 'ORD_4614-publico.pdf', 'El ORD 4614 debe enlazar la copia con el correo tapado');
$revisar(Documentos::porId('gg-083')['archivo'] === 'epv/GG_083-publico.pdf', 'La carta GG/083 debe enlazar la copia con el correo tapado');
$revisar(Documentos::porId('ord-dop-1061')['archivo'] === 'mop/ORD_DOP_1061-publico.pdf', 'El Ord. DOP 1061 debe enlazar la copia con el correo tapado');
$revisar(in_array('epv/SEP_411-publico.pdf', array_column(Documentos::porId('gg-083')['anexos'], 'archivo'), true), 'La carta SEP 411 debe enlazarse en su copia con el correo tapado');

// ── Sitio compilado ──────────────────────────────────────────────────────────────────────────────

$paginas = ['index', 'manifiesto', 'documentos', 'propuesta', 'mapa', 'galeria', 'opinion', '404'];
array_push($paginas, ...array_map(fn ($c) => 'opinion/' . $c['id'], $columnas));
$html = [];
foreach ($paginas as $p) {
    $archivo = match ($p) {
        'index' => "{$build}/index.html",
        '404' => "{$build}/404.html", // Netlify la muestra para cualquier ruta que no exista
        default => "{$build}/{$p}/index.html",
    };
    $revisar(is_file($archivo), "No se generó {$archivo}");
    $html[$p] = is_file($archivo) ? file_get_contents($archivo) : '';
}

// Ningún archivo prohibido en el build ni enlazado desde el HTML
$todo = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($build, FilesystemIterator::SKIP_DOTS));
foreach ($todo as $f) {
    $rel = substr($f->getPathname(), strlen($build) + 1);
    $revisar(! esProhibido($rel), "El build contiene un archivo con datos personales: {$rel}");
}
foreach ($html as $p => $h) {
    $revisar(! str_contains($h, 'Solicitud_AP024T0001549') && ! str_contains($h, 'ORD_4614.pdf'), "La página {$p} enlaza un documento con datos personales");
    $revisar(! preg_match('/\[\[[a-z][a-z0-9-]*(\||\]\])/', $h), "La página {$p} tiene una marca [[...]] sin convertir");
}

// Contenido: fichas, zonas, principios y razones con su ancla
foreach (Documentos::todos() as $d) {
    $revisar(str_contains($html['documentos'], 'id="doc-' . $d['id'] . '"'), "Documentos: falta la ficha {$d['id']}");
}
foreach ($mapa['zonas'] as $z) {
    $revisar(str_contains($html['mapa'], 'id="zona-' . $z['id'] . '"'), "Mapa: falta la zona {$z['id']}");
}
foreach (require Sitio::datos('manifiesto.php') as $p) {
    $revisar(str_contains($html['manifiesto'], 'id="p-' . $p['id'] . '"'), "Manifiesto: falta el principio {$p['id']}");
}
foreach (require Sitio::datos('propuesta.php') as $p) {
    $revisar(str_contains($html['propuesta'], 'id="r-' . $p['id'] . '"'), "Propuesta: falta la razón {$p['id']}");
}
foreach ($columnas as $c) {
    $revisar(str_contains($html['opinion'], '/opinion/' . $c['id'] . '"'), "Opinión: la lista no enlaza la columna {$c['id']}");
}
foreach (Cronograma::todos() as $e) {
    $revisar(str_contains($html['index'], 'id="ev-' . $e['id'] . '"'), "Portada: falta el evento {$e['id']} del cronograma");
}

// Índice del buscador: JSON válido, con todos los tipos y sin marcas sin convertir. Sus enlaces se revisan abajo.
$indice = is_file("{$build}/buscar.json") ? json_decode(file_get_contents("{$build}/buscar.json"), true) : null;
$revisar(is_array($indice) && array_is_list($indice) && $indice, "No se generó {$build}/buscar.json o no es una lista JSON");
foreach (is_array($indice) ? $indice : [] as $e) {
    $revisar(isset($e['k'], $e['n'], $e['u'], Buscador::TIPOS[$e['k']]), 'Buscador: entrada incompleta o de tipo desconocido: ' . json_encode($e, JSON_UNESCAPED_UNICODE));
    $texto = implode(' ', array_filter([$e['n'] ?? '', $e['m'] ?? '', $e['x'] ?? '', $e['a'] ?? '']));
    $revisar(! str_contains($texto, '[[') && ! str_contains($texto, '**'), "Buscador: «{$e['n']}» tiene marcas sin convertir");
}
foreach (array_keys(Buscador::TIPOS) as $k) {
    $revisar(in_array($k, array_column($indice ?? [], 'k'), true), "Buscador: no hay ninguna entrada de tipo {$k}");
}

// Cada término marcado en una página tiene su entrada en el glosario al pie
foreach (['documentos', 'propuesta', 'mapa'] as $p) {
    preg_match_all('/data-term="([a-z0-9-]+)"/', $html[$p], $m);
    $revisar(! empty($m[1]), "La página {$p} no tiene términos del glosario");
    foreach (array_unique($m[1]) as $id) {
        $revisar(str_contains($html[$p], 'id="g-' . $id . '"'), "Falta la entrada «{$id}» en el glosario de {$p}");
    }
}

// Enlaces internos: cada página o archivo existe y cada #ancla está en su página
$config = require Sitio::raiz('config.php');
if (str_contains($build, 'production')) {
    $config = array_merge($config, require Sitio::raiz('config.production.php'));
}
$base = rtrim((string) $config['baseUrl'], '/');
$anclas = [];
foreach ($html as $p => $h) {
    preg_match_all('/\sid="([^"]+)"/', $h, $m);
    $anclas[$p === 'index' ? '/' : "/{$p}"] = array_flip($m[1]);
}
// El índice del buscador entra en la revisión como una página más: sus enlaces (u, img) van en JSON con "\/"
$fuentes = $html + ['buscar.json' => implode("\n", array_map(
    fn ($e) => 'href="' . htmlspecialchars($e['u'] ?? '') . '"' . (isset($e['img']) ? ' src="' . htmlspecialchars($e['img']) . '"' : ''),
    is_array($indice) ? $indice : []
))];
foreach ($fuentes as $p => $h) {
    // href, src y srcset, url('...') del CSS y rutas dentro de JSON (con "\/")
    $h = str_replace('\/', '/', $h);
    preg_match_all('#(?:href|src)="([^"]+)"|srcset="([^"]+)"|url\([\'"]?([^\'")]+)#', $h, $m, PREG_SET_ORDER);
    $urls = [];
    foreach ($m as $x) {
        if (! empty($x[2])) {
            foreach (explode(',', $x[2]) as $parte) {
                $urls[] = strtok(trim($parte), ' ');
            }
        } else {
            $urls[] = $x[1] !== '' ? $x[1] : ($x[3] ?? '');
        }
    }
    preg_match_all('#"(/archivos/[^"\s]+)"#', $h, $json);
    $urls = array_merge($urls, $json[1]);

    foreach (array_unique($urls) as $url) {
        $url = html_entity_decode($url);
        if ($base !== '' && str_starts_with($url, $base)) {
            $url = substr($url, strlen($base)) ?: '/';
        }
        if (! str_starts_with($url, '/') || str_starts_with($url, '//') || str_starts_with($url, '/api/')) {
            continue;
        }
        [$ruta, $ancla] = array_pad(explode('#', $url, 2), 2, null);
        $ruta = rawurldecode(strtok($ruta, '?'));
        $destino = $build . $ruta;
        $existe = is_file($destino) || is_file(rtrim($destino, '/') . '/index.html');
        $revisar($existe, "Página {$p}: enlace roto {$url}");
        $pagina = rtrim($ruta, '/') ?: '/';
        if ($existe && $ancla && isset($anclas[$pagina]) && ! str_starts_with($ancla, 'page=')) {
            $revisar(isset($anclas[$pagina][$ancla]), "Página {$p}: el ancla #{$ancla} no existe en {$pagina}");
        }
    }
}

// ── Resultado ────────────────────────────────────────────────────────────────────────────────────

if ($errores) {
    fwrite(STDERR, "✗ " . count($errores) . " problema(s):\n  - " . implode("\n  - ", array_unique($errores)) . "\n");
    exit(1);
}
echo "✓ Sitio verificado: " . count($paginas) . " páginas, " . count(archivosEnlazados()) . " archivos enlazados, sin enlaces rotos.\n";
