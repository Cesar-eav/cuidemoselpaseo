---
permalink: 404.html
---
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <title>Página no encontrada · Cuidemos el Paseo Wheelwright</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo-cuidemoselpaseo-192.png') }}">
    <meta name="robots" content="noindex">

@include('_partials.base-head')
<style>
.nf { padding-block: clamp(48px, 10vw, 120px); }
.nf h1 { font-size: clamp(2rem, 6vw, 3.4rem); margin-block: 10px 16px; }
.nf p { max-width: 60ch; }
.nf ul { display: flex; flex-wrap: wrap; gap: 10px; list-style: none; padding: 0; margin: 28px 0 0; }
.btn {
  display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border-radius: 10px; border: 0; cursor: pointer;
  background: var(--btn-bg); color: var(--btn-fg); text-decoration: none; font: inherit; font-weight: 700;
}
.btn.sec { background: transparent; color: var(--ink); box-shadow: inset 0 0 0 2px var(--line); }
.btn.sec:hover { box-shadow: inset 0 0 0 2px var(--ink-2); }
</style>
</head>

<body>
@include('_partials.topbar', ['actual' => '', 'secciones' => []])

<main class="nf">
  <div class="wrap">
    <p class="eyebrow">Error 404</p>
    <h1>Esta página no existe</h1>
    <p>Puede que el enlace esté mal escrito o que la página se haya movido. Desde aquí puedes seguir recorriendo el Paseo:</p>
    <ul>
      <li><a class="btn" href="{{ route('paseo.index') }}">Ir al inicio</a></li>
      <li><a class="btn sec" href="{{ route('paseo.documentos') }}">Documentos</a></li>
      <li><a class="btn sec" href="{{ route('paseo.galeria') }}">Galería</a></li>
      <li><a class="btn sec" href="{{ route('paseo.mapa') }}">Mapa</a></li>
    </ul>
  </div>
</main>

<footer>
  <div class="wrap">
    <div class="lane" role="presentation"></div>
    <p><span class="name">Cuidemos el Paseo Wheelwright</span> · Valparaíso · <a href="https://www.instagram.com/cuidemospaseowheelwright/" target="_blank" rel="noopener noreferrer">Instagram @cuidemospaseowheelwright</a></p>
  </div>
</footer>
</body>
</html>
