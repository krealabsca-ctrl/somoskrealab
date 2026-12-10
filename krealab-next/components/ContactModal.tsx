"use client";

import { FormEvent, useEffect, useRef, useState } from "react";
import { useLang } from "@/components/LanguageProvider";

const TO = "ventas@somoskrealab.com";

type Status = "idle" | "sending" | "ok" | "error";

export default function ContactModal({
  open,
  onClose,
}: {
  open: boolean;
  onClose: () => void;
}) {
  const { t } = useLang();
  const c = t.contact;
  const [status, setStatus] = useState<Status>("idle");
  const firstField = useRef<HTMLInputElement>(null);

  // Escape para cerrar, bloqueo de scroll y foco inicial
  useEffect(() => {
    if (!open) return;
    setStatus("idle");
    const onKey = (e: KeyboardEvent) => e.key === "Escape" && onClose();
    window.addEventListener("keydown", onKey);
    const prev = document.body.style.overflow;
    document.body.style.overflow = "hidden";
    const id = setTimeout(() => firstField.current?.focus(), 50);
    return () => {
      window.removeEventListener("keydown", onKey);
      document.body.style.overflow = prev;
      clearTimeout(id);
    };
  }, [open, onClose]);

  if (!open) return null;

  const submit = async (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const form = e.currentTarget;
    const data = Object.fromEntries(new FormData(form).entries());
    setStatus("sending");
    try {
      const res = await fetch("/api/contact", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data),
      });
      if (!res.ok) throw new Error(String(res.status));
      form.reset();
      setStatus("ok");
    } catch {
      setStatus("error");
    }
  };

  const services = [...t.services.items.map((s) => s.title), c.other];

  return (
    <div
      className="admin-overlay"
      onClick={(e) => e.target === e.currentTarget && onClose()}
    >
      <div
        className="admin-panel contact-panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="contact-title"
      >
        <button className="admin-close" onClick={onClose} aria-label={c.close}>
          ✕
        </button>

        {status === "ok" ? (
          <div className="contact-ok">
            <h3 id="contact-title" style={{ margin: 0 }}>{c.okTitle}</h3>
            <p>{c.okText}</p>
            <button className="btn-primary" onClick={onClose}>
              {c.close}
            </button>
          </div>
        ) : (
          <>
            <span className="contact-tag">{c.tag}</span>
            <h3 id="contact-title">{c.title}</h3>
            <p className="admin-note" style={{ marginBottom: 0 }}>{c.intro}</p>

            <form className="admin-form contact-form" onSubmit={submit}>
              {/* Honeypot anti-spam: los humanos no lo ven */}
              <input
                className="hp"
                type="text"
                name="website"
                tabIndex={-1}
                autoComplete="off"
                aria-hidden="true"
              />
              <label>
                {c.name}
                <input ref={firstField} name="nombre" required maxLength={120} autoComplete="name" />
              </label>
              <label>
                {c.email}
                <input name="correo" type="email" required maxLength={160} autoComplete="email" />
              </label>
              <label>
                {c.service}
                <select name="servicio" defaultValue={services[0]}>
                  {services.map((s) => (
                    <option key={s}>{s}</option>
                  ))}
                </select>
              </label>
              <label>
                {c.message}
                <textarea name="mensaje" required rows={4} minLength={10} maxLength={4000} />
              </label>

              <button
                type="submit"
                className="btn-primary contact-submit"
                disabled={status === "sending"}
              >
                {status === "sending" ? c.sending : c.send}{" "}
                <span className="arrow">→</span>
              </button>

              {status === "error" && (
                <p className="contact-err" role="alert">
                  {c.err} <a href={`mailto:${TO}`}>{TO}</a>
                </p>
              )}
              <p className="contact-foot">{c.foot}</p>
            </form>
          </>
        )}
      </div>
    </div>
  );
}
