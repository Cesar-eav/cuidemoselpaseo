{{--
  Tarjeta de una columna de opinión, en la portada y en /opinion.
  @include('_partials.columna-tarjeta', ['c' => $columna, 'nivel' => 'h2'])
--}}
@php($foto = \Paseo\Opinion::foto($c))
@once
<style>
.col-card {
  position: relative; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); overflow: hidden;
  margin-top: 24px; background: var(--card-solid); border: 1px solid var(--line); border-radius: 16px;
  box-shadow: 0 10px 28px -18px rgba(10, 37, 64, .45);
}
.col-card img { display: block; width: 100%; height: 100%; min-height: 260px; object-fit: cover; }
.col-card .t { padding: clamp(18px, 3vw, 32px); align-self: center; }
.col-card h2, .col-card h3 { font-size: clamp(1.4rem, 3vw, 1.95rem); font-weight: 800; font-stretch: 104%; line-height: 1.12; margin: 0; }
/* El enlace del título cubre toda la tarjeta */
.col-card a { color: var(--ink); text-decoration: none; }
.col-card a::after { content: ""; position: absolute; inset: 0; border-radius: 16px; }
.col-card a:focus-visible { outline: none; }
.col-card a:focus-visible::after { outline: 3px solid var(--yellow); outline-offset: -3px; }
.col-card:hover a { text-decoration: underline; }
.col-card .firma { margin-top: 12px; font-weight: 700; }
.col-card .firma span { font-weight: 400; color: var(--ink-2); }
.col-card .ade { margin-top: 10px; color: var(--ink-2); }
@media (max-width: 760px) {
  .col-card { grid-template-columns: minmax(0, 1fr); }
  .col-card img { height: auto; min-height: 0; aspect-ratio: 16 / 9; }
}
</style>
@endonce
<article class="col-card">
  <img src="{{ $foto['src'] }}" alt="" width="{{ $foto['w'] }}" height="{{ $foto['h'] }}" loading="lazy" decoding="async">
  <div class="t">
    <{{ $nivel }}><a href="{{ route('paseo.columna', $c['id']) }}">{{ $c['titulo'] }}</a></{{ $nivel }}>
    <p class="firma">{{ $c['autor'] }} <span>· <time datetime="{{ $c['publicada'] }}">{{ \Paseo\Opinion::fecha($c) }}</time></span></p>
    <p class="ade">{{ \Paseo\Opinion::adelanto($c) }}</p>
  </div>
</article>
