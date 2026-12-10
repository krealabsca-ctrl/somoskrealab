import { NextResponse } from "next/server";

export const runtime = "nodejs";

const RESEND_URL = "https://api.resend.com/emails";
const hits = new Map<string, number[]>(); // límite simple por IP (por instancia)

function clean(v: unknown, max: number) {
  return String(v ?? "").replace(/\r/g, "").trim().slice(0, max);
}
function oneLine(v: string) {
  return v.replace(/\s+/g, " ");
}

export async function POST(req: Request) {
  const ip = req.headers.get("x-forwarded-for")?.split(",")[0]?.trim() ?? "anon";
  const now = Date.now();
  const recent = (hits.get(ip) ?? []).filter((t) => now - t < 10 * 60_000);
  if (recent.length >= 5) {
    return NextResponse.json({ error: "rate_limited" }, { status: 429 });
  }

  let body: Record<string, unknown>;
  try {
    body = await req.json();
  } catch {
    return NextResponse.json({ error: "bad_json" }, { status: 400 });
  }

  // Honeypot: si viene lleno es un bot; respondemos OK sin enviar nada.
  if (clean(body.website, 200)) return NextResponse.json({ ok: true });

  const nombre = oneLine(clean(body.nombre, 120));
  const correo = oneLine(clean(body.correo, 160));
  const servicio = oneLine(clean(body.servicio, 80));
  const mensaje = clean(body.mensaje, 4000);

  if (!nombre || mensaje.length < 10 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) {
    return NextResponse.json({ error: "invalid" }, { status: 400 });
  }

  const apiKey = process.env.RESEND_API_KEY;
  if (!apiKey) {
    console.error("[contact] Falta RESEND_API_KEY");
    return NextResponse.json({ error: "not_configured" }, { status: 500 });
  }

  const to = process.env.CONTACT_TO || "ventas@somoskrealab.com";
  const from = process.env.CONTACT_FROM || "Krealab Web <onboarding@resend.dev>";

  const res = await fetch(RESEND_URL, {
    method: "POST",
    headers: {
      Authorization: `Bearer ${apiKey}`,
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      from,
      to: [to],
      reply_to: correo,
      subject: `Nuevo proyecto — ${nombre}`,
      text: `Nombre: ${nombre}\nCorreo: ${correo}\nServicio: ${servicio}\n\n${mensaje}`,
    }),
  });

  if (!res.ok) {
    console.error("[contact] Resend falló", res.status, await res.text());
    return NextResponse.json({ error: "send_failed" }, { status: 502 });
  }

  hits.set(ip, [...recent, now]);
  return NextResponse.json({ ok: true });
}
