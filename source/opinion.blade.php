@php($columnas = \Paseo\Opinion::todas())
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>Opinión · Cuidemos el Paseo Wheelwright</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <meta name="description" content="Columnas de opinión sobre el Paseo Wheelwright y el borde costero de Valparaíso.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Opinión · Cuidemos el Paseo Wheelwright">
    <meta property="og:description" content="Columnas de opinión sobre el Paseo Wheelwright y el borde costero de Valparaíso.">
    <meta property="og:url" content="{{ route('paseo.opinion') }}">
    <meta property="og:site_name" content="Cuidemos el Paseo Wheelwright">
    <meta property="og:image" content="{{ asset('archivos/banner/fondo-10.webp') }}">
    <meta name="twitter:card" content="summary_large_image">

@include('_partials.base-head')
@include('_partials.lectura')
<style>
/* Portada más baja que en las otras páginas: lo que importa es la lista */
.hero { min-height: clamp(300px, 46vh, 460px); min-height: clamp(300px, 46svh, 460px); }
.columnas > .wrap > .col-card:first-child { margin-top: 0; }
</style>
</head>

<body>
@include('_partials.topbar', ['actual' => 'opinion', 'secciones' => []])

<header class="hero" id="top" style="--hero: url('{{ asset('archivos/banner/fondo-10.webp') }}'); --hero-m: url('{{ asset('archivos/banner/fondo-10-movil.webp') }}')">
  <div class="wrap">
    <p class="eyebrow"><b>Opinión</b> · Cuidemos el Paseo Wheelwright</p>
    <h1>Columnas</h1>
    <p class="lead">Miradas personales sobre el Paseo Wheelwright y el borde costero de Valparaíso.</p>
  </div>
</header>

<main>
<section class="columnas" aria-label="Columnas de opinión">
  <div class="wrap">
@foreach ($columnas as $c)
    @include('_partials.columna-tarjeta', ['c' => $c, 'nivel' => 'h2'])
@endforeach
  </div>
</section>
</main>

<footer>
  <div class="wrap">
    <div class="lane" role="presentation"></div>
    <p><span class="name">Cuidemos el Paseo Wheelwright</span> · Valparaíso · <a href="https://www.instagram.com/cuidemospaseowheelwright/" target="_blank" rel="noopener noreferrer">Instagram @cuidemospaseowheelwright</a></p>
    <p>Cada columna expresa la opinión de quien la firma.</p>
  </div>
</footer>

@include('_partials.contacto-flotante')

</body>

</html>
