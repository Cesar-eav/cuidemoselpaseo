// node --test "tests/*.test.mjs"   (Node 20 o superior; sin dependencias)
import test from 'node:test';
import assert from 'node:assert/strict';
import { manejar, escapar, validar } from '../netlify/functions/contacto.mjs';

const ENV = { TELEGRAM_BOT_TOKEN: 'token', TELEGRAM_CHAT_ID: '123' };

function peticion(campos, method = 'POST') {
  const body = new FormData();
  for (const [k, v] of Object.entries(campos)) body.append(k, v);
  return new Request('https://ejemplo.cl/api/contacto', method === 'POST' ? { method, body } : { method });
}

function telegramFalso(ok = true) {
  const llamadas = [];
  const fetchFn = async (url, init) => {
    llamadas.push({ url, cuerpo: JSON.parse(init.body) });
    return new Response(ok ? '{"ok":true}' : '{"ok":false}', { status: ok ? 200 : 400 });
  };
  return { fetchFn, llamadas };
}

const valido = { motivo: 'unirme', nombre: 'Ana', whatsapp: '+56 9 1234 5678', correo: '', mensaje: '' };

test('envía el aviso a Telegram con los datos escapados', async () => {
  const { fetchFn, llamadas } = telegramFalso();
  const r = await manejar(peticion({ ...valido, nombre: '<b>Ana</b> & Co', mensaje: 'Hola <script>' }), { env: ENV, fetchFn });

  assert.equal(r.status, 200);
  assert.deepEqual(await r.json(), { ok: true });
  assert.equal(llamadas.length, 1);
  assert.equal(llamadas[0].url, 'https://api.telegram.org/bottoken/sendMessage');
  assert.equal(llamadas[0].cuerpo.chat_id, '123');
  assert.equal(llamadas[0].cuerpo.parse_mode, 'HTML');
  assert.match(llamadas[0].cuerpo.text, /Motivo: Quiere unirse/);
  assert.match(llamadas[0].cuerpo.text, /Nombre: &lt;b&gt;Ana&lt;\/b&gt; &amp; Co/);
  assert.match(llamadas[0].cuerpo.text, /Mensaje: Hola &lt;script&gt;/);
  assert.doesNotMatch(llamadas[0].cuerpo.text, /Correo:/);
});

test('la trampa para bots responde ok sin avisar', async () => {
  const { fetchFn, llamadas } = telegramFalso();
  const r = await manejar(peticion({ ...valido, web: 'http://spam' }), { env: ENV, fetchFn });

  assert.equal(r.status, 200);
  assert.equal(llamadas.length, 0);
});

test('exige nombre y al menos WhatsApp o correo, con los mensajes de siempre', async () => {
  const { fetchFn, llamadas } = telegramFalso();
  const r = await manejar(peticion({ motivo: 'unirme', nombre: ' ', whatsapp: '', correo: '' }), { env: ENV, fetchFn });
  const j = await r.json();

  assert.equal(r.status, 422);
  assert.deepEqual(j.errors.nombre, ['Escribe tu nombre.']);
  assert.deepEqual(j.errors.correo, ['Indica un WhatsApp o un correo.']);
  assert.deepEqual(j.errors.whatsapp, ['Indica un WhatsApp o un correo.']);
  assert.equal(llamadas.length, 0);
});

test('rechaza correo inválido, motivo desconocido y textos largos', () => {
  const { errors } = validar({ ...valido, correo: 'no-es-correo', motivo: 'otro', mensaje: 'x'.repeat(1001), nombre: 'n'.repeat(101) });

  assert.deepEqual(errors.correo, ['El correo no es válido.']);
  assert.deepEqual(errors.motivo, ['Elige una opción.']);
  assert.ok(errors.mensaje);
  assert.ok(errors.nombre);
});

test('si Telegram falla o faltan las variables responde 502', async () => {
  const falla = await manejar(peticion(valido), { env: ENV, fetchFn: telegramFalso(false).fetchFn });
  assert.equal(falla.status, 502);
  assert.match((await falla.json()).message, /No pudimos enviar/);

  const sinVariables = await manejar(peticion(valido), { env: {}, fetchFn: telegramFalso().fetchFn });
  assert.equal(sinVariables.status, 502);
});

test('solo acepta POST', async () => {
  const r = await manejar(peticion({}, 'GET'), { env: ENV });
  assert.equal(r.status, 405);
});

test('escapar cubre los caracteres de HTML', () => {
  assert.equal(escapar(`<a href="x">'&'</a>`), '&lt;a href=&quot;x&quot;&gt;&#039;&amp;&#039;&lt;/a&gt;');
});
