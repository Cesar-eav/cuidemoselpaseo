{{--
  Buscador del sitio: ventana que abre el botón #bus-btn de la barra superior (o las teclas «/» y Ctrl/⌘+K).
  Lo incluye _partials/topbar. El índice (/buscar.json, de Paseo\Buscador) se descarga la primera vez que se abre.
  Busca sin tildes ni mayúsculas; cada palabra tiene que aparecer en la entrada, y pesa más si está en el título.
--}}
<style>
/* Solo la lupa: con el texto «Buscar» la barra no cabe en su ancho máximo (1080 px) */
.bus-btn {
  flex: none; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 38px; padding: 0;
  border-radius: 10px; border: 1px solid var(--line); cursor: pointer;
  background: var(--card-solid); color: var(--ink);
}
.bus-btn:hover { border-color: var(--ink-2); }
.bus-btn svg { flex: none; width: 18px; height: 18px; }
/* Con la lupa, la barra no cabe entre 901 y 1000 px: el desplegable de secciones se angosta un poco */
@media (min-width: 901px) and (max-width: 1000px) { .tb-btn { width: 184px; } .tb-btn .pre { display: none; } }
@media (max-width: 900px) {
  .bus-btn { margin-left: auto; }
  .bus-btn + .tb-btn { margin-left: 0; }
}

html:has(dialog.bus[open]) { overflow: hidden; }
dialog.bus {
  width: min(720px, calc(100vw - 32px)); max-width: none; max-height: min(760px, calc(100dvh - 12vh));
  margin: 7vh auto auto; padding: 0; border: 1px solid var(--line); border-radius: 16px;
  background: var(--card-solid); color: var(--ink); box-shadow: 0 30px 80px -20px rgba(4, 20, 38, .6);
  overflow: hidden;
}
dialog.bus[open] { display: flex; }
dialog.bus::backdrop { background: rgba(4, 20, 38, .55); }
.bus-caja { display: flex; flex-direction: column; width: 100%; min-height: 0; }
.bus-caja > * { flex: none; }
.bus-cab { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-bottom: 1px solid var(--line); }
.bus-cab > svg { flex: none; width: 22px; height: 22px; color: var(--ink-2); }
.bus-cab input {
  flex: 1; min-width: 0; padding: 8px 2px; border: 0; outline: none; background: transparent;
  color: var(--ink); font: 500 1.15rem var(--f-body);
}
.bus-cab input::-webkit-search-cancel-button { display: none; }
.bus-cerrar {
  flex: none; padding: 4px 8px; border: 1px solid var(--line); border-radius: 6px; cursor: pointer;
  background: transparent; color: var(--ink-2); font: 500 .75rem var(--f-mono);
}
.bus-cerrar:hover { color: var(--ink); border-color: var(--ink-2); }
.bus-filtros { display: flex; gap: 6px; padding: 10px 14px 0; overflow-x: auto; scrollbar-width: none; }
.bus-filtros[hidden] { display: none; }
.bus-filtros button {
  flex: none; padding: 5px 11px; border-radius: 999px; border: 1px solid var(--line); cursor: pointer;
  background: transparent; color: var(--ink); font: 600 .85rem var(--f-body); white-space: nowrap;
}
.bus-filtros button span { margin-left: 4px; font: 500 .75rem var(--f-mono); color: var(--ink-2); }
.bus-filtros button[aria-pressed="true"] { background: var(--btn-bg); color: var(--btn-fg); border-color: transparent; }
.bus-filtros button[aria-pressed="true"] span { color: inherit; opacity: .8; }
.bus-estado { margin: 0; padding: 10px 16px 4px; font: 500 .75rem var(--f-mono); letter-spacing: .04em; color: var(--ink-2); }
.bus-estado:empty { display: none; }
.bus-caja > .bus-cuerpo { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 4px 8px 10px; }
.bus-lista { list-style: none; margin: 0; padding: 0; }
.bus-lista li a {
  display: flex; gap: 12px; align-items: flex-start; padding: 10px; border-radius: 10px;
  color: var(--ink); text-decoration: none;
}
.bus-lista li a:hover, .bus-lista li[aria-selected="true"] a { background: color-mix(in srgb, var(--sky-3) 55%, transparent); }
.bus-lista li[aria-selected="true"] a { box-shadow: inset 3px 0 0 var(--yellow); }
.bus-lista img { flex: none; width: 58px; height: 58px; object-fit: cover; border-radius: 8px; background: var(--line); }
.bus-r { display: grid; gap: 2px; min-width: 0; }
.bus-k { font: 500 .68rem var(--f-mono); letter-spacing: .08em; text-transform: uppercase; color: var(--ink-2); }
.bus-n { font: 700 1.02rem/1.3 var(--f-display); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.bus-m { font-size: .86rem; color: var(--ink-2); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.bus-x { font-size: .9rem; line-height: 1.45; color: var(--ink-2); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
/* --yellow es el acento de cada página (azul en la portada): suave, para que el texto se lea con cualquiera */
.bus-lista mark { background: color-mix(in srgb, var(--yellow) 40%, transparent); color: inherit; border-radius: 2px; padding: 0 1px; }
.bus-mas {
  display: block; margin: 6px auto 4px; padding: 8px 16px; border-radius: 999px; border: 1px solid var(--line); cursor: pointer;
  background: transparent; color: var(--ink); font: 600 .9rem var(--f-body);
}
.bus-mas[hidden] { display: none; }
.bus-ayuda { padding: 8px 8px 6px; color: var(--ink-2); font-size: .95rem; }
.bus-ayuda[hidden] { display: none; }
.bus-ayuda p { margin: 0 0 10px; }
.bus-ayuda ul { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 6px; }
.bus-ayuda button {
  padding: 5px 11px; border-radius: 999px; border: 1px dashed var(--line); cursor: pointer;
  background: transparent; color: var(--ink); font: 500 .88rem var(--f-body);
}
.bus-ayuda button:hover { border-style: solid; border-color: var(--ink-2); }
.bus-sr { position: absolute; width: 1px; height: 1px; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; }
@media (max-width: 600px) {
  dialog.bus { width: 100vw; max-height: none; height: 100dvh; margin: 0; border: 0; border-radius: 0; }
  .bus-m { white-space: normal; }
}
</style>

<dialog class="bus" id="bus" aria-labelledby="bus-titulo">
  <div class="bus-caja">
    <div class="bus-cab" role="search">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6"/></svg>
      <label class="bus-sr" for="bus-q" id="bus-titulo">Buscar en el sitio</label>
      <input type="search" id="bus-q" placeholder="Instituciones, documentos, fechas, lugares…" autocomplete="off" spellcheck="false"
             role="combobox" aria-expanded="false" aria-controls="bus-lista" aria-autocomplete="list">
      <button type="button" class="bus-cerrar" data-bus-cerrar aria-label="Cerrar el buscador">Esc</button>
    </div>
    <div class="bus-filtros" id="bus-filtros" role="group" aria-label="Filtrar por tipo" hidden></div>
    <p class="bus-estado" id="bus-estado" role="status" aria-live="polite"></p>
    <div class="bus-cuerpo">
      <ul class="bus-lista" id="bus-lista" role="listbox" aria-label="Resultados"></ul>
      <button type="button" class="bus-mas" id="bus-mas" hidden>Ver más resultados</button>
      <div class="bus-ayuda" id="bus-ayuda">
        <p>Busca en los documentos, el glosario, el cronograma, el mapa, el manifiesto, la propuesta y la galería. Por ejemplo:</p>
        <ul>
@foreach (['SENAPRED', 'comodato', 'julio 2026', 'Parque Barón', 'enrocado', 'luminarias', 'Transparencia'] as $ejemplo)
          <li><button type="button" data-bus-ej>{{ $ejemplo }}</button></li>
@endforeach
        </ul>
      </div>
    </div>
  </div>
</dialog>

<script>
(function () {
  var dlg = document.getElementById('bus');
  var btn = document.getElementById('bus-btn');
  if (!dlg || !btn || typeof dlg.showModal !== 'function') return;
  var q = document.getElementById('bus-q');
  var lista = document.getElementById('bus-lista');
  var estado = document.getElementById('bus-estado');
  var filtros = document.getElementById('bus-filtros');
  var mas = document.getElementById('bus-mas');
  var ayuda = document.getElementById('bus-ayuda');
  var INDICE = @json(asset('buscar.json'));
  var TIPOS = @json(\Paseo\Buscador::TIPOS);
  var PLURAL = { institucion: 'Instituciones', concepto: 'Conceptos', documento: 'Documentos', fecha: 'Fechas', lugar: 'Lugares', idea: 'Ideas', opinion: 'Columnas', foto: 'Fotos' };
  var ORDEN = Object.keys(TIPOS);
  var PASO = 40;
  var indice = null, carga = null, todos = [], filtro = 'todo', mostrados = 0, sel = -1, palabras = [];

  function normal(s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }
  function esc(s) { return s.replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  function cargar() {
    if (!carga) {
      carga = fetch(INDICE).then(function (r) {
        if (!r.ok) throw new Error(r.status);
        return r.json();
      }).then(function (datos) {
        indice = datos.map(function (e, i) {
          e._n = normal(e.n); e._m = normal(e.m || ''); e._x = normal(e.x || ''); e._a = normal(e.a || '');
          e._r = ORDEN.indexOf(e.k); e._i = i;
          return e;
        });
      }).catch(function (err) { carga = null; throw err; });
    }
    return carga;
  }

  // ── Búsqueda ──────────────────────────────────────────────────────────────────────────────────
  function inicioDePalabra(texto, pos) { return pos === 0 || !/[a-z0-9]/.test(texto.charAt(pos - 1)); }

  function puntaje(e, frase) {
    var s = 0, enTitulo = false;
    for (var j = 0; j < palabras.length; j++) {
      var w = palabras[j], p = e._n.indexOf(w);
      if (p !== -1) { s += inicioDePalabra(e._n, p) ? 30 : 14; enTitulo = true; continue; }
      if (e._m.indexOf(w) !== -1 || e._a.indexOf(w) !== -1) { s += 9; continue; }
      p = e._x.indexOf(w);
      if (p !== -1) { s += inicioDePalabra(e._x, p) ? 4 : 2; continue; }
      return 0;
    }
    if (e._n === frase) s += 120;
    else if (e._n.indexOf(frase) === 0) s += 60;
    else if (palabras.length > 1 && e._n.indexOf(frase) !== -1) s += 30;
    else if (palabras.length > 1 && e._x.indexOf(frase) !== -1) s += 8;
    // Entre títulos que coinciden, los cortos son más específicos («Parque Barón» antes que un convenio que lo nombra)
    if (enTitulo) s += 12 * (1 - Math.min(e._n.length, 80) / 80);
    return s;
  }

  function buscar() {
    var frase = normal(q.value).replace(/\s+/g, ' ').trim();
    palabras = frase.split(' ').map(function (w) { return w.replace(/^[^a-z0-9$]+|[^a-z0-9]+$/g, ''); })
      .filter(function (w) { return w !== ''; });
    todos = [];
    if (!palabras.length) return;
    indice.forEach(function (e) {
      var s = puntaje(e, frase);
      if (s) todos.push({ e: e, s: s });
    });
    todos.sort(function (a, b) { return b.s - a.s || a.e._r - b.e._r || a.e._i - b.e._i; });
  }

  // ── Resaltado y extracto ─────────────────────────────────────────────────────────────────────
  // Normaliza letra por letra para saber en qué posición del texto original cae cada coincidencia
  function marcar(texto, desde, hasta) {
    desde = desde || 0; hasta = hasta == null ? texto.length : hasta;
    var trozo = texto.slice(desde, hasta), norm = '', pos = [];
    for (var i = 0; i < trozo.length; i++) {
      var n = normal(trozo.charAt(i));
      for (var k = 0; k < n.length; k++) { norm += n.charAt(k); pos.push(i); }
    }
    var on = new Array(trozo.length + 1).join('0').split('');
    palabras.forEach(function (w) {
      var p = norm.indexOf(w);
      while (p !== -1) {
        for (var k = p; k < p + w.length; k++) on[pos[k]] = '1';
        p = norm.indexOf(w, p + w.length);
      }
    });
    var html = '', abierto = false;
    for (var i2 = 0; i2 < trozo.length; i2++) {
      if (on[i2] === '1' && !abierto) { html += '<mark>'; abierto = true; }
      if (on[i2] !== '1' && abierto) { html += '</mark>'; abierto = false; }
      html += esc(trozo.charAt(i2));
    }
    return html + (abierto ? '</mark>' : '');
  }

  function extracto(e) {
    if (!e.x) return '';
    var LARGO = 170, primera = -1;
    palabras.forEach(function (w) {
      var p = e._x.indexOf(w);
      if (p !== -1 && (primera === -1 || p < primera)) primera = p;
    });
    var desde = 0;
    if (primera > 70) {
      desde = e.x.lastIndexOf(' ', primera - 50) + 1;
    }
    var hasta = Math.min(e.x.length, desde + LARGO);
    if (hasta < e.x.length) hasta = Math.max(e.x.lastIndexOf(' ', hasta), desde + 40);
    return (desde > 0 ? '…' : '') + marcar(e.x, desde, hasta) + (hasta < e.x.length ? '…' : '');
  }

  // ── Pintar ───────────────────────────────────────────────────────────────────────────────────
  function visibles() {
    return filtro === 'todo' ? todos : todos.filter(function (r) { return r.e.k === filtro; });
  }

  function pintarFiltros() {
    var cuenta = {};
    todos.forEach(function (r) { cuenta[r.e.k] = (cuenta[r.e.k] || 0) + 1; });
    if (filtro !== 'todo' && !cuenta[filtro]) filtro = 'todo';
    var html = '<button type="button" data-k="todo" aria-pressed="' + (filtro === 'todo') + '">Todo<span>' + todos.length + '</span></button>';
    ORDEN.forEach(function (k) {
      if (cuenta[k]) html += '<button type="button" data-k="' + k + '" aria-pressed="' + (filtro === k) + '">' + PLURAL[k] + '<span>' + cuenta[k] + '</span></button>';
    });
    filtros.innerHTML = html;
    filtros.hidden = todos.length === 0;
  }

  function item(r, i) {
    var e = r.e;
    return '<li role="option" id="bus-o-' + i + '" aria-selected="false"><a href="' + esc(e.u) + '" tabindex="-1">'
      + (e.img ? '<img src="' + esc(e.img) + '" alt="" loading="lazy" width="58" height="58">' : '')
      + '<span class="bus-r"><span class="bus-k">' + TIPOS[e.k] + '</span>'
      + '<span class="bus-n">' + marcar(e.n) + '</span>'
      + (e.m ? '<span class="bus-m">' + marcar(e.m) + '</span>' : '')
      + (e.x ? '<span class="bus-x">' + extracto(e) + '</span>' : '')
      + '</span></a></li>';
  }

  function pintar(desdeCero) {
    var lista2 = visibles();
    if (desdeCero) { lista.innerHTML = ''; mostrados = 0; elegir(-1); }
    var hasta = Math.min(lista2.length, mostrados + PASO), html = '';
    for (var i = mostrados; i < hasta; i++) html += item(lista2[i], i);
    lista.insertAdjacentHTML('beforeend', html);
    mostrados = hasta;
    mas.hidden = mostrados >= lista2.length;
    q.setAttribute('aria-expanded', lista2.length ? 'true' : 'false');
  }

  function actualizar() {
    var texto = q.value.trim();
    try { sessionStorage.setItem('bus-q', q.value); } catch (err) {}
    ayuda.hidden = texto !== '';
    if (!texto) {
      todos = []; filtros.hidden = true; lista.innerHTML = ''; mas.hidden = true; estado.textContent = '';
      q.setAttribute('aria-expanded', 'false'); elegir(-1);
      return;
    }
    if (!indice) {
      estado.textContent = 'Cargando…';
      cargar().then(actualizar, function () {
        estado.textContent = 'No se pudo cargar el buscador. Revisa tu conexión e inténtalo de nuevo.';
      });
      return;
    }
    buscar();
    pintarFiltros();
    pintar(true);
    var n = visibles().length;
    estado.textContent = todos.length
      ? (n === 1 ? '1 resultado' : n + ' resultados') + (filtro !== 'todo' ? ' en ' + PLURAL[filtro].toLowerCase() : '')
      : 'Sin resultados para «' + texto + '». Prueba con menos palabras o con otra forma de decirlo.';
  }

  // ── Selección con el teclado ─────────────────────────────────────────────────────────────────
  function elegir(i, conMouse) {
    var viejo = lista.querySelector('[aria-selected="true"]');
    if (viejo) viejo.setAttribute('aria-selected', 'false');
    sel = i;
    var nuevo = i >= 0 ? document.getElementById('bus-o-' + i) : null;
    if (nuevo) {
      nuevo.setAttribute('aria-selected', 'true');
      q.setAttribute('aria-activedescendant', nuevo.id);
      if (!conMouse) nuevo.scrollIntoView({ block: 'nearest' });
    } else {
      q.removeAttribute('aria-activedescendant');
    }
  }

  // Va al resultado. En la misma página y con el mismo #ancla el navegador no avisa: se avisa a mano,
  // para que cada página haga lo suyo (abrir el glosario plegado, mostrar la carpeta, abrir la foto)
  function ir(a) {
    dlg.close();
    var ruta = function (p) { return p.replace(/\/+$/, '') || '/'; };
    if (ruta(a.pathname) === ruta(location.pathname) && a.hash && a.hash === location.hash) {
      var destino = document.getElementById(decodeURIComponent(a.hash.slice(1)));
      if (destino) destino.scrollIntoView();
      window.dispatchEvent(new HashChangeEvent('hashchange'));
      return true;
    }
    return false;
  }

  // ── Abrir y cerrar ───────────────────────────────────────────────────────────────────────────
  function abrir() {
    if (dlg.open) { q.focus(); q.select(); return; }
    if (!q.value) {
      try { q.value = sessionStorage.getItem('bus-q') || ''; } catch (err) {}
    }
    dlg.showModal();
    btn.setAttribute('aria-expanded', 'true');
    q.focus();
    q.select();
    actualizar();
  }

  btn.addEventListener('click', abrir);
  btn.addEventListener('pointerenter', function () { cargar().catch(function () {}); }, { once: true });
  dlg.addEventListener('close', function () { btn.setAttribute('aria-expanded', 'false'); });
  dlg.addEventListener('click', function (e) {
    if (e.target === dlg || e.target.closest('[data-bus-cerrar]')) dlg.close();
  });

  document.addEventListener('keydown', function (e) {
    var t = e.target, escribiendo = t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName);
    if ((e.key === '/' && !escribiendo && !e.ctrlKey && !e.metaKey && !e.altKey) || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) {
      if (document.querySelector('dialog[open]:not(#bus)')) return;
      e.preventDefault();
      abrir();
    }
  });

  var espera;
  q.addEventListener('input', function () {
    clearTimeout(espera);
    espera = setTimeout(actualizar, indice ? 60 : 0);
  });
  q.addEventListener('keydown', function (e) {
    var n = Math.min(mostrados, visibles().length);
    if (e.key === 'ArrowDown' && n) {
      e.preventDefault();
      if (sel === n - 1 && !mas.hidden) pintar(false);
      elegir(Math.min(sel + 1, mostrados - 1));
    } else if (e.key === 'ArrowUp' && n) {
      e.preventDefault();
      elegir(Math.max(sel - 1, -1));
    } else if (e.key === 'Escape') {
      // El campo de búsqueda usaría Esc para borrarse: aquí cierra la ventana y deja la consulta para la próxima vez
      e.preventDefault();
      dlg.close();
    } else if (e.key === 'Enter') {
      e.preventDefault();
      var li = document.getElementById('bus-o-' + Math.max(sel, 0));
      var a = li && li.querySelector('a');
      if (a && !ir(a)) location.href = a.href;
    }
  });

  lista.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (a && !e.ctrlKey && !e.metaKey && !e.shiftKey && e.button === 0 && ir(a)) e.preventDefault();
  });
  lista.addEventListener('mousemove', function (e) {
    var li = e.target.closest('li[role="option"]');
    if (li && li.id !== 'bus-o-' + sel) elegir(+li.id.slice(6), true);
  });
  filtros.addEventListener('click', function (e) {
    var b = e.target.closest('button[data-k]');
    if (!b) return;
    filtro = b.getAttribute('data-k');
    actualizar();
    q.focus();
  });
  mas.addEventListener('click', function () { pintar(false); });
  ayuda.addEventListener('click', function (e) {
    var b = e.target.closest('[data-bus-ej]');
    if (!b) return;
    q.value = b.textContent;
    actualizar();
    q.focus();
  });
})();
</script>
