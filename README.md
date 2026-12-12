# Cuidemos el Paseo Wheelwright

Sitio del movimiento Cuidemos el Paseo Wheelwright (Valparaíso). Es un sitio estático compilado con [Jigsaw](https://jigsaw.tighten.com) (Blade + PHP) y publicado en Netlify. El formulario «Únete / Pide información» es una Netlify Function que avisa al grupo de Telegram.

Antes vivía en El Pionero, en `/cuidemoselpaseo`. Las vistas y los datos se trajeron casi sin cambios.

## Páginas

| URL | Archivo | Datos |
|---|---|---|
| `/` | `source/index.blade.php` | `datos/cronograma.php`, `datos/manifiesto.php` (adelanto) |
| `/manifiesto` | `source/manifiesto.blade.php` | `datos/manifiesto.php` |
| `/documentos` | `source/documentos.blade.php` | `datos/documentos.php`, `datos/glosario.php` |
| `/propuesta` | `source/propuesta.blade.php` | `datos/propuesta.php` |
| `/mapa` | `source/mapa.blade.php` | `datos/mapa.php`, `datos/mapa.geojson` |
| `/galeria` | `source/galeria.blade.php` | `datos/galeria.php` |
| `/opinion` | `source/opinion.blade.php` | `datos/opinion.php` |
| `/opinion/{id}` | `source/_layouts/columna.blade.php` | `datos/opinion.php` (una página por columna) |
| (404) | `source/404.blade.php` | — |
| `/buscar.json` | `source/buscar.blade.json` | índice del buscador, armado por `src/Buscador.php` con todos los anteriores |

Las partes comunes (cabecera, barra superior, buscador, glosario, formulario) están en `source/_partials/`. El componente `<x-paseo.termino id="...">` está en `source/_components/paseo/`.

## Requisitos

- PHP 8.2 o superior y Composer
- Node 20 o superior, solo para los tests de la función

```bash
composer install
```

## Trabajar en local

```bash
vendor/bin/jigsaw build              # compila en build_local/
php scripts/verificar.php build_local
vendor/bin/jigsaw serve              # http://localhost:8000
node --test "tests/*.test.mjs"       # tests del formulario
```

Al terminar, `verificar.php` debe decir `✓ Sitio verificado: 9 páginas, … archivos enlazados, sin enlaces rotos.` y los tests deben decir `# pass 7` y `# fail 0`.

En local el formulario no envía nada (`/api/contacto` existe solo en Netlify). Para probarlo completo, usa `netlify dev` con `TELEGRAM_BOT_TOKEN` y `TELEGRAM_CHAT_ID` en un `.env`. Ese archivo no va en git.

## Cómo editar el contenido

- **Textos**: casi todo está en `datos/*.php`. Cada archivo explica su formato al comienzo. En los textos, `[[id]]` o `[[id|texto]]` enlaza un término del glosario y `**texto**` pone negrita.
- **Términos nuevos**: se agregan a `datos/glosario.php`. Si una página usa un término que no existe, el build local falla y te dice cuál es.
- **Documentos nuevos**: copia el PDF a `source/archivos/documentos/` (o pásalo con el script de abajo) y agrega su ficha a `datos/documentos.php`. Si un archivo no está, la ficha sale sin enlace y `verificar.php` lo reporta.
- **Cronograma de la portada**: un evento por entrada en `datos/cronograma.php`, con sus fuentes.
- **Columnas de opinión**: una entrada por columna en `datos/opinion.php`, con su foto (una pieza de la galería) y, si hace falta, una nota de la redacción al pie. La imagen para compartir es `source/archivos/opinion/{id}.jpg` (1200×630); sin ella se usa la foto. La página, la lista de `/opinion`, la tarjeta de la portada y el buscador se arman solos. Cada columna nueva suma una página a la cuenta de `verificar.php`.
- **Buscador**: la lupa de la barra (o las teclas `/` y Ctrl+K) busca en el glosario, los documentos y sus hitos, el cronograma, las zonas del mapa, el manifiesto, la propuesta, las columnas de opinión y la galería. Lo que se agrega a esos datos aparece solo. Para sumar otro tipo de contenido, se agrega en `src/Buscador.php`; cada resultado enlaza a un ancla que `verificar.php` revisa.
- **Fotos nuevas**: ve las instrucciones al comienzo de `datos/galeria.php`. Cada foto necesita `<nombre>-800.webp` y `<nombre>-1800.webp` en `source/archivos/galeria/`.

### Copiar archivos desde El Pionero

`scripts/copiar-archivos.php` copia los PDF, las fotos y los banners que nombran los datos, y nada más:

```bash
php scripts/copiar-archivos.php ../elpionero/public/cuidemos_el_paseo --simular   # muestra qué copiaría
php scripts/copiar-archivos.php ../elpionero/public/cuidemos_el_paseo
```

### Transparencia y datos personales

Las **solicitudes** de Transparencia se muestran como un resumen de lo pedido. Su PDF no se publica, porque el comprobante trae el correo personal de quien la hizo. Las **respuestas** oficiales sí se enlazan. Las que traen el correo del solicitante se publican en una copia con el correo tapado (solo imagen, sin texto): `ORD_4614-publico.pdf`, `mop/ORD_DOP_1061-publico.pdf` (carta + minuta), `epv/GG_083-publico.pdf` y `epv/SEP_411-publico.pdf`.

`Solicitud_*.pdf` y los originales con correo (`ORD_4614.pdf`, `83.pdf`, `Ord. DOP N° 1061…`, `Carta SEP N°411…`) no deben estar en `source/`. El script de copia no los copia, y el build falla si aparecen o si alguna página los enlaza.

## Publicar en Netlify

1. Sube este repositorio a GitHub (o GitLab o Bitbucket). Pesa unos 210 MB por los PDF, las fotos y los videos. Ningún archivo pasa de 50 MB.
2. En Netlify, elige **Add new project → Import an existing project** y selecciona el repositorio. `netlify.toml` ya define el comando de build, la carpeta `build_production` y la carpeta de funciones, así que no hay que llenar nada más.
3. En **Project configuration → Environment variables**, agrega `TELEGRAM_BOT_TOKEN` y `TELEGRAM_CHAT_ID`, con los mismos valores del `.env` de El Pionero.
4. Lanza el deploy. En el log deberías ver `✓ Sitio verificado` antes de `Site is live`.
5. En **Domain management**, agrega el dominio propio y apunta su DNS a Netlify. Netlify activa HTTPS solo. El siguiente deploy usa ese dominio en `og:url` y `og:image`, porque los toma de la variable `URL`.

Cada `git push` a `main` publica una versión nueva. Si `verificar.php` encuentra un problema, el build falla y queda publicada la versión anterior.

### El formulario

`netlify/functions/contacto.mjs` responde en `/api/contacto`. Valida los mismos campos y entrega los mismos mensajes que tenía El Pionero, tiene una trampa para bots y acepta como máximo 5 envíos cada 3 minutos por IP. Si Telegram falla o faltan las variables, responde 502 y la persona ve «No pudimos enviar tu mensaje…». Los errores quedan en **Logs → Functions** de Netlify.

## Estructura

```
config.php / config.production.php   configuración de Jigsaw (dirección del sitio, Clarity, enlace a El Pionero)
datos/                               contenido editable
source/                              páginas Blade, parciales, componente y archivos públicos (archivos/, logo)
src/                                 clases PHP: Glosario, Documentos, Galeria, Cronograma, Opinion, Buscador, Sitio y helpers route()/asset()
scripts/                             copiar-archivos.php, verificar.php
netlify/functions/contacto.mjs       formulario → Telegram
tests/                               tests de la función (node --test)
```

`route('paseo.documentos')` y `asset(...)` en las vistas son helpers propios (`src/helpers.php`) que reemplazan a los de Laravel, así las vistas siguen iguales a las de El Pionero.
