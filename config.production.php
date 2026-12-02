<?php

/*
 * Dirección del sitio para og:url, og:image y los enlaces. Netlify la entrega en cada build:
 * - CONTEXT=production → URL: el dominio propio cuando está conectado (si no, https://<sitio>.netlify.app).
 * - deploy previews y ramas → DEPLOY_PRIME_URL, para que la vista previa no enlace al sitio publicado.
 * Se puede forzar con SITE_URL.
 */
$url = getenv('SITE_URL')
    ?: (getenv('CONTEXT') === 'production' || ! getenv('DEPLOY_PRIME_URL') ? getenv('URL') : getenv('DEPLOY_PRIME_URL'))
    ?: 'https://cuidemoselpaseo.netlify.app';

return [
    'production' => true,
    'baseUrl' => rtrim($url, '/'),
];
