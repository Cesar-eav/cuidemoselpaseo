{{-- Página de una columna de opinión: /opinion/{id}. La genera la colección «opinion» (config.php) desde datos/opinion.php. --}}
@use('Paseo\Glosario', 'G')
@use('Paseo\Opinion', 'O')
@php
    $c = O::porId($page->columna);
    $foto = O::foto($c);
    $url = route('paseo.columna', $c['id']);
    $otras = array_filter(O::todas(), fn ($o) => $o['id'] !== $c['id']);
@endphp
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>{{ $c['titulo'] }} · Cuidemos el Paseo Wheelwright</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <meta name="description" content="{{ O::adelanto($c) }}">
    <meta name="author" content="{{ $c['autor'] }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $c['titulo'] }}">
    <meta property="og:description" content="Columna de {{ $c['autor'] }}. {{ O::adelanto($c) }}">
    <meta property="og:url" content="{{ $url }}">
    <meta property="og:site_name" content="Cuidemos el Paseo Wheelwright">
    <meta property="og:image" content="{{ O::imagen($c) }}">
    <meta property="og:image:alt" content="{{ $foto['d'] ?? $foto['t'] }}">
    <meta property="article:published_time" content="{{ $c['publicada'] }}">
    <meta name="twitter:card" content="summary_large_image">

@include('_partials.base-head')
@include('_partials.lectura')
<style>
/* Concept: una página de diario. Una sola columna angosta para leer de corrido; la foto es lo único que se sale. */
.columna { padding-block: clamp(32px, 6vw, 64px) clamp(28px, 5vw, 48px); }
.columna .angosta { max-width: 720px; margin-inline: auto; }
.columna .eyebrow a { color: inherit; }
.columna h1 { font-size: clamp(2rem, 5.6vw, 3.3rem); font-weight: 900; font-stretch: 106%; line-height: 1.04; letter-spacing: -.01em; margin-top: 12px; }
.firma { margin-top: 20px; padding-top: 14px; border-top: 6px solid var(--yellow); }
.firma b { display: block; font-family: var(--f-display); font-size: 1.16rem; font-weight: 800; }
.firma span { color: var(--ink-2); }
.columna figure { margin: 28px auto; max-width: 940px; }
.columna figure img { display: block; width: 100%; height: auto; aspect-ratio: 16 / 9; object-fit: cover; border-radius: 14px; }
.columna figcaption { margin-top: 8px; font-size: .9rem; color: var(--ink-2); }
.texto { font-size: clamp(1.12rem, 2.1vw, 1.22rem); line-height: 1.68; }
.texto p + p { margin-top: 1.15em; }
.texto p:first-child { font-size: 1.14em; line-height: 1.5; }
.nota { margin-top: 36px; padding: 16px 20px; border-left: 4px solid var(--blue); border-radius: 0 12px 12px 0; background: var(--card-solid); }
.nota h2 { font-size: 1.08rem; font-weight: 800; }
.nota p { margin-top: 6px; }
.pie { margin-top: 36px; padding-top: 18px; border-top: 1px solid var(--line); }
.otras h2 { font-size: clamp(1.4rem, 3vw, 1.9rem); }
</style>
</head>

<body>
@include('_partials.topbar', ['actual' => 'opinion', 'secciones' => []])

<main id="top">
<article class="columna" id="columna">
  <div class="wrap">
    <header class="angosta">
      <p class="eyebrow"><a href="{{ route('paseo.opinion') }}">Opinión</a></p>
      <h1>{{ $c['titulo'] }}</h1>
      <p class="firma">
        <b>{{ $c['autor'] }}</b>
        <span>@isset ($c['sobre_autor']){{ $c['sobre_autor'] }} · @endisset<time datetime="{{ $c['publicada'] }}">{{ O::fecha($c) }}</time>@isset ($c['escrita']) · Escrita a {{ $c['escrita'] }}@endisset</span>
      </p>
    </header>
    <figure>
      <img src="{{ $foto['src2'] }}" srcset="{{ $foto['src'] }} 800w, {{ $foto['src2'] }} 1800w" sizes="(max-width: 980px) 100vw, 940px" alt="{{ $foto['d'] ?? $foto['t'] }}" width="{{ $foto['w'] }}" height="{{ $foto['h'] }}">
      <figcaption>{{ $foto['t'] }}, {{ $foto['fecha']->isoFormat('D [de] MMMM [de] YYYY') }}. <a href="{{ route('paseo.galeria') }}#foto-{{ $foto['nombre'] }}">Ver en la galería</a></figcaption>
    </figure>
    <div class="texto angosta">
@foreach ($c['parrafos'] as $p)
      <p>{{ G::marcar($p) }}</p>
@endforeach
    </div>
@isset ($c['nota'])
    <aside class="angosta" aria-labelledby="nota-t">
      <div class="nota">
        <h2 id="nota-t">Nota de la redacción · {{ O::fecha($c['nota']) }}</h2>
        <p>{{ G::marcar($c['nota']['texto']) }}</p>
        <p class="src">Fuentes: @foreach ($c['nota']['fuentes'] as $f)<a href="{{ route('paseo.documentos') }}#doc-{{ $f['doc'] }}">{{ $f['texto'] }}</a>{{ $loop->last ? '' : ' · ' }}@endforeach</p>
      </div>
    </aside>
@endisset
    <div class="pie angosta">
      <p class="src">Esta columna expresa la opinión de quien la firma.</p>
      <div class="acciones">
        <button type="button" class="btn" data-compartir>Compartir</button>
        <a class="btn sec" href="{{ route('paseo.index') }}#estado">Ver el estado del paseo</a>
      </div>
    </div>
  </div>
</article>

@if ($otras)
<section class="otras">
  <div class="wrap">
    <h2>Otras columnas</h2>
@foreach (array_slice($otras, 0, 3) as $o)
    @include('_partials.columna-tarjeta', ['c' => $o, 'nivel' => 'h3'])
@endforeach
  </div>
</section>
@endif
</main>

<footer>
  <div class="wrap">
    <div class="lane" role="presentation"></div>
    <p><span class="name">Cuidemos el Paseo Wheelwright</span> · Valparaíso · <a href="https://www.instagram.com/cuidemospaseowheelwright/" target="_blank" rel="noopener noreferrer">Instagram @cuidemospaseowheelwright</a></p>
  </div>
</footer>

<script>
// Compartir: menú nativo del teléfono o, si no existe, copia el enlace
(function () {
  var b = document.querySelector('[data-compartir]');
  if (!b) return;
  var url = location.href.split('#')[0];
  b.addEventListener('click', function () {
    if (navigator.share) {
      navigator.share({ title: document.title, url: url }).catch(function () {});
    } else if (navigator.clipboard) {
      navigator.clipboard.writeText(url).then(function () {
        b.textContent = 'Enlace copiado';
        setTimeout(function () { b.textContent = 'Compartir'; }, 2500);
      });
    }
  });
})();
</script>

@include('_partials.contacto-flotante')

</body>

</html>
