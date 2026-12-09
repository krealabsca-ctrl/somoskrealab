"use client";

import { Fragment } from "react";

/**
 * Título que divide su texto en palabras para la animación "reveal-words".
 * Render declarativo (en vez de innerHTML imperativo) para que el cambio de
 * idioma vuelva a generar los <span> correctamente.
 *
 * El espacio va ENTRE los <span> (no dentro): como cada palabra es
 * display:inline-block, un espacio final dentro del span se recorta.
 */
export default function RevealWords({ text }: { text: string }) {
  const words = text.trim().split(/\s+/);
  return (
    <h2 className="reveal-words">
      {words.map((w, i) => (
        <Fragment key={i}>
          {i > 0 && " "}
          <span className="word" style={{ transitionDelay: `${i * 0.05}s` }}>
            {w}
          </span>
        </Fragment>
      ))}
    </h2>
  );
}
