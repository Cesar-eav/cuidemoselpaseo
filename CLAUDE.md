# Cuidemos el Paseo Wheelwright — guía para Claude

Sitio estático **Jigsaw 1.8** (Blade + PHP 8.2+) publicado en **Netlify**. El formulario de contacto es una Netlify Function que avisa por Telegram. Viene de la sección `/cuidemoselpaseo` de El Pionero (`../elpionero`), que redirige 301 hacia aquí. Detalles para personas en `README.md`.

## Comandos

```bash
vendor/bin/jigsaw build && php scripts/verificar.php build_local   # compilar y revisar (debe decir «✓ Sitio verificado»)
node --test "tests/*.test.mjs"                                     # función de contacto
php scripts/copiar-archivos.php <carpeta> [--simular]              # traer PDF/fotos que nombran los datos
```

## Reglas

- **Datos personales**: nunca publicar `Solicitud_*.pdf` ni `ORD_4614.pdf` (original). Las solicitudes de Transparencia se resumen sin PDF; las respuestas sí se enlazan. Se usa `ORD_4614-publico.pdf` (correo tapado). `scripts/archivos.php` (`ARCHIVOS_PROHIBIDOS`) y `verificar.php` lo hacen cumplir.
- Las vistas usan `route('paseo.*')`, `route('revista.show', slug)` y `asset()` de `src/helpers.php` (imitan Laravel a propósito): no reemplazarlos por URLs a mano.
- Rutas: páginas en `/`, `/manifiesto`, `/documentos`, `/propuesta`, `/mapa`, `/galeria`, `/opinion` y `/opinion/{id}`; archivos en `/archivos/{documentos,galeria,banner}/`. Si se agrega una página, sumarla al `match` de `route()` y a `$paginas` en `scripts/verificar.php`.
- Glosario: marcas `[[id]]` / `[[id|texto]]` en `datos/*.php` y `<x-paseo.termino id="...">` en vistas; en build local un id inexistente lanza excepción.
- Buscador: la ventana está en `source/_partials/buscador.blade.php` (incluida por `topbar`) y descarga `/buscar.json` (`source/buscar.blade.json` → `src/Buscador.php`). Cada entrada enlaza a un ancla (`#doc-`, `#g-`, `#ev-`, `#zona-`, `#p-`, `#r-`, `#foto-`, `#columna`) que `verificar.php` revisa. Un tipo de contenido nuevo se suma en `Buscador::indice()`.
- Opinión: cada columna es una entrada de `datos/opinion.php` (`src/Opinion.php`); su página la genera la colección `opinion` de `config.php` con `source/_layouts/columna.blade.php`. El texto es del autor: corregir erratas, no contenido.
- El cronograma de la portada sale de `datos/cronograma.php` (`src/Cronograma.php`), no se escribe en Blade.
- `config.production.php` toma la dirección de `URL` / `DEPLOY_PRIME_URL` (Netlify). Clarity solo en producción.
- La función `netlify/functions/contacto.mjs` debe responder como Laravel (`200 {ok}`, `422 {errors:{campo:[msg]}}`, `502 {message}`): el JS de `source/_partials/contacto-flotante.blade.php` depende de eso.
