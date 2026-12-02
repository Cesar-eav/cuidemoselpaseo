// Formulario «Únete / Pide información» (source/_partials/contacto-flotante.blade.php): avisa al grupo de Telegram.
// Responde igual que el PaseoContactoController que tenía El Pionero, así el JS del formulario no cambió:
//   200 {ok: true} · 422 {errors: {campo: [mensaje]}} · 502 {ok: false, message}
// Variables de entorno en Netlify: TELEGRAM_BOT_TOKEN y TELEGRAM_CHAT_ID.

const MENSAJES = {
  nombre: 'Escribe tu nombre.',
  motivo: 'Elige una opción.',
  contacto: 'Indica un WhatsApp o un correo.',
  correo: 'El correo no es válido.',
};
const FALLA = 'No pudimos enviar tu mensaje. Inténtalo de nuevo o escríbenos por Instagram.';

const json = (status, body) =>
  new Response(JSON.stringify(body), { status, headers: { 'Content-Type': 'application/json; charset=utf-8' } });

// parse_mode HTML: todo lo que escribe la persona se escapa
export const escapar = (s) =>
  String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');

const CORREO = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/** Valida los campos. Devuelve {errors} (como Laravel: campo => [mensajes]) o {datos}. */
export function validar(campos) {
  const v = (k) => (typeof campos[k] === 'string' ? campos[k].trim() : '');
  const datos = { nombre: v('nombre'), motivo: v('motivo'), mensaje: v('mensaje'), correo: v('correo'), whatsapp: v('whatsapp') };
  const errors = {};
  const error = (campo, msg) => (errors[campo] ??= []).push(msg);

  if (!datos.nombre) error('nombre', MENSAJES.nombre);
  else if (datos.nombre.length > 100) error('nombre', 'El nombre es demasiado largo.');

  if (!['unirme', 'informacion'].includes(datos.motivo)) error('motivo', MENSAJES.motivo);

  if (datos.mensaje.length > 1000) error('mensaje', 'El mensaje es demasiado largo (máximo 1000 caracteres).');

  if (!datos.correo && !datos.whatsapp) {
    error('correo', MENSAJES.contacto);
    error('whatsapp', MENSAJES.contacto);
  }
  if (datos.correo && (datos.correo.length > 150 || !CORREO.test(datos.correo))) error('correo', MENSAJES.correo);
  if (datos.whatsapp.length > 30) error('whatsapp', 'El WhatsApp es demasiado largo.');

  return Object.keys(errors).length ? { errors } : { datos };
}

export function textoTelegram(d) {
  const motivo = d.motivo === 'unirme' ? 'Quiere unirse' : 'Pide más información';

  return (
    '🙋 <b>Nuevo contacto – Cuidemos el Paseo</b>\n' +
    `Motivo: ${motivo}\n` +
    `Nombre: ${escapar(d.nombre)}\n` +
    (d.whatsapp ? `WhatsApp: ${escapar(d.whatsapp)}\n` : '') +
    (d.correo ? `Correo: ${escapar(d.correo)}\n` : '') +
    (d.mensaje ? `Mensaje: ${escapar(d.mensaje)}` : '')
  ).trim();
}

export async function enviarTelegram(texto, { token, chatId, fetchFn = fetch } = {}) {
  if (!token || !chatId) {
    console.warn('[paseo-contacto] faltan TELEGRAM_BOT_TOKEN o TELEGRAM_CHAT_ID');
    return false;
  }
  try {
    const r = await fetchFn(`https://api.telegram.org/bot${token}/sendMessage`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ chat_id: chatId, text: texto, parse_mode: 'HTML' }),
      signal: AbortSignal.timeout(8000),
    });
    if (!r.ok) {
      console.warn('[paseo-contacto] envío falló', r.status, await r.text().catch(() => ''));
      return false;
    }
    return true;
  } catch (e) {
    console.warn('[paseo-contacto] Telegram no respondió', e?.message);
    return false;
  }
}

/** Lógica del formulario; env y fetchFn se pueden reemplazar en los tests (tests/contacto.test.mjs). */
export async function manejar(req, { env = process.env, fetchFn = fetch } = {}) {
  if (req.method !== 'POST') {
    return json(405, { ok: false, message: 'Método no permitido.' });
  }

  let campos;
  try {
    campos = Object.fromEntries(await req.formData());
  } catch {
    return json(400, { ok: false, message: FALLA });
  }

  // Trampa para bots: un humano nunca ve ni llena este campo
  if (typeof campos.web === 'string' && campos.web.trim() !== '') {
    return json(200, { ok: true });
  }

  const { errors, datos } = validar(campos);
  if (errors) {
    return json(422, { message: Object.values(errors)[0][0], errors });
  }

  const ok = await enviarTelegram(textoTelegram(datos), {
    token: env.TELEGRAM_BOT_TOKEN,
    chatId: env.TELEGRAM_CHAT_ID,
    fetchFn,
  });

  return ok ? json(200, { ok: true }) : json(502, { ok: false, message: FALLA });
}

// Netlify llama con (req, context): el context no se pasa a manejar()
export default (req) => manejar(req);

export const config = {
  path: '/api/contacto',
  // Máximo 5 envíos cada 3 minutos por IP (El Pionero tenía 5 cada 10 minutos; 180 s es el máximo de Netlify)
  rateLimit: {
    windowLimit: 5,
    windowSize: 180,
    aggregateBy: ['ip', 'domain'],
  },
};
