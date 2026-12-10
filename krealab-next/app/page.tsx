"use client";

import { useEffect, useState } from "react";
import Portfolio from "@/components/Portfolio";
import RevealWords from "@/components/RevealWords";
import ContactModal from "@/components/ContactModal";
import HeroVisual from "@/components/HeroVisual";
import { useLang } from "@/components/LanguageProvider";
import { LANGS } from "@/lib/i18n";

export default function Home() {
  const { lang, setLang, t } = useLang();
  const [contactOpen, setContactOpen] = useState(false);

  useEffect(() => {
    const cleanups: Array<() => void> = [];

    /* ---------- Año footer ---------- */
    const yearEl = document.getElementById("year");
    if (yearEl) yearEl.textContent = String(new Date().getFullYear());

    /* ---------- Loader ---------- */
    const loader = document.getElementById("loader");
    const loaderBar = document.getElementById("loaderBar");
    const loaderPct = document.getElementById("loaderPct");
    let p = 0;
    const tick = setInterval(() => {
      p += Math.random() * 18;
      if (p >= 100) {
        p = 100;
        clearInterval(tick);
      }
      if (loaderBar) loaderBar.style.width = p + "%";
      if (loaderPct) loaderPct.textContent = Math.floor(p) + "%";
      if (p === 100) {
        setTimeout(() => {
          loader?.classList.add("done");
          document.querySelector(".hero-title")?.classList.add("in");
        }, 350);
      }
    }, 140);
    cleanups.push(() => clearInterval(tick));

    /* ---------- Custom cursor ---------- */
    const cursor = document.getElementById("cursor");
    const dot = document.getElementById("cursorDot");
    let cx = 0,
      cy = 0,
      tx = 0,
      ty = 0,
      raf = 0;
    const desktop = window.matchMedia("(min-width:900px)").matches;
    if (cursor && dot && desktop) {
      const onMove = (e: MouseEvent) => {
        tx = e.clientX;
        ty = e.clientY;
        dot.style.transform = `translate(${tx}px,${ty}px) translate(-50%,-50%)`;
      };
      const render = () => {
        cx += (tx - cx) * 0.18;
        cy += (ty - cy) * 0.18;
        cursor.style.transform = `translate(${cx}px,${cy}px) translate(-50%,-50%)`;
        raf = requestAnimationFrame(render);
      };
      const onOver = (e: Event) => {
        if ((e.target as Element).closest('[data-cursor="hover"], a, button'))
          cursor.classList.add("grow");
      };
      const onOut = (e: Event) => {
        if ((e.target as Element).closest('[data-cursor="hover"], a, button'))
          cursor.classList.remove("grow");
      };
      window.addEventListener("mousemove", onMove);
      document.addEventListener("mouseover", onOver);
      document.addEventListener("mouseout", onOut);
      render();
      cleanups.push(() => {
        window.removeEventListener("mousemove", onMove);
        document.removeEventListener("mouseover", onOver);
        document.removeEventListener("mouseout", onOut);
        cancelAnimationFrame(raf);
      });
    }

    /* ---------- Nav scroll + progress ---------- */
    const nav = document.getElementById("nav");
    const progress = document.getElementById("scrollProgress");
    const onScroll = () => {
      nav?.classList.toggle("scrolled", window.scrollY > 40);
      const h = document.documentElement.scrollHeight - window.innerHeight;
      if (progress) progress.style.width = (window.scrollY / h) * 100 + "%";
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
    cleanups.push(() => window.removeEventListener("scroll", onScroll));

    /* ---------- Mobile nav ---------- */
    const toggle = document.getElementById("navToggle");
    const links = document.querySelector(".nav-links");
    const onToggle = () => {
      toggle?.classList.toggle("open");
      links?.classList.toggle("open");
    };
    toggle?.addEventListener("click", onToggle);
    const closeMenu = () => {
      toggle?.classList.remove("open");
      links?.classList.remove("open");
    };
    const linkEls = links?.querySelectorAll("a") ?? [];
    linkEls.forEach((a) => a.addEventListener("click", closeMenu));
    cleanups.push(() => {
      toggle?.removeEventListener("click", onToggle);
      linkEls.forEach((a) => a.removeEventListener("click", closeMenu));
    });

    /* ---------- Intersection reveals ---------- */
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            e.target.classList.add("in");
            io.unobserve(e.target);
          }
        });
      },
      { threshold: 0.18 }
    );
    document
      .querySelectorAll(".reveal, .reveal-words, .cta-title")
      .forEach((el) => io.observe(el));
    cleanups.push(() => io.disconnect());

    /* ---------- Count-up stats ---------- */
    const countIO = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          const el = e.target as HTMLElement;
          const target = Number(el.dataset.count);
          const start = performance.now();
          const dur = 1800;
          const run = (now: number) => {
            const p = Math.min((now - start) / dur, 1);
            const v = 1 + (target - 1) * (1 - Math.pow(1 - p, 3));
            el.textContent = String(Math.round(v));
            if (p < 1) requestAnimationFrame(run);
          };
          requestAnimationFrame(run);
          countIO.unobserve(el);
        });
      },
      { threshold: 0.6 }
    );
    document.querySelectorAll<HTMLElement>(".num[data-count]").forEach((el) => countIO.observe(el));
    cleanups.push(() => countIO.disconnect());

    /* ---------- Hero orb parallax ---------- */
    const orb = document.getElementById("heroOrb");
    const onOrb = (e: MouseEvent) => {
      const x = (e.clientX / window.innerWidth - 0.5) * 30;
      const y = (e.clientY / window.innerHeight - 0.5) * 30;
      if (orb) orb.style.transform = `translate(${x}px,${y}px)`;
    };
    if (orb) window.addEventListener("mousemove", onOrb);
    cleanups.push(() => window.removeEventListener("mousemove", onOrb));

    return () => cleanups.forEach((fn) => fn());
  }, []);

  const goUp = () => {
    const opts: ScrollToOptions = { top: 0, behavior: "smooth" };
    const scroller = (document.scrollingElement || document.documentElement) as HTMLElement;
    scroller.scrollTo(opts);
    if (scroller !== document.body) document.body.scrollTo(opts);
  };

  return (
    <>
      {/* Custom cursor */}
      <div className="cursor" id="cursor" />
      <div className="cursor-dot" id="cursorDot" />

      {/* Page loader */}
      <div className="loader" id="loader">
        <img className="loader-logo-img" src="/logo.png" alt="Krealab" />
        <div className="loader-bar">
          <span id="loaderBar" />
        </div>
        <div className="loader-pct" id="loaderPct">
          0%
        </div>
      </div>

      {/* Animated background */}
      <div className="bg-grid" />
      <div className="blob blob-1" />
      <div className="blob blob-2" />
      <div className="blob blob-3" />

      {/* Progress bar */}
      <div className="scroll-progress" id="scrollProgress" />

      {/* NAV */}
      <header className="nav" id="nav">
        <a href="#inicio" className="brand" data-cursor="hover">
          <img className="brand-logo" src="/logo.png" alt="Krealab" />
        </a>
        <nav className="nav-links">
          <a href="#inicio" data-cursor="hover">{t.nav.inicio}</a>
          <a href="#estudio" data-cursor="hover">{t.nav.estudio}</a>
          <a href="#trabajo" data-cursor="hover">{t.nav.trabajo}</a>
          <a href="#servicios" data-cursor="hover">{t.nav.servicios}</a>
          <a href="#contacto" data-cursor="hover">{t.nav.contacto}</a>
        </nav>
        <div className="nav-right">
          <div className="lang-switch" role="group" aria-label="Idioma">
            {LANGS.map((l) => (
              <button
                key={l.code}
                className={"lang-btn" + (lang === l.code ? " active" : "")}
                data-cursor="hover"
                aria-pressed={lang === l.code}
                onClick={() => setLang(l.code)}
              >
                {l.label}
              </button>
            ))}
          </div>
          <button type="button" className="btn-chat" data-cursor="hover" onClick={() => setContactOpen(true)}>
            <span className="dot" /> {t.nav.chat}
          </button>
        </div>
        <button className="nav-toggle" id="navToggle" aria-label="Menú">
          <span />
          <span />
        </button>
      </header>

      {/* HERO */}
      <section className="hero" id="inicio">
        <div className="hero-inner">
          <p className="hero-eyebrow reveal">{t.hero.eyebrow}</p>
          <h1 className="hero-title">
            <span className="line"><span>{t.hero.t1}</span></span>
            <span className="line"><span>{t.hero.t2} <em>{t.hero.em}</em></span></span>
            {t.hero.t3 && <span className="line"><span>{t.hero.t3}</span></span>}
          </h1>
          <p className="hero-sub reveal">{t.hero.sub}</p>
          <div className="hero-cta reveal">
            <a href="#trabajo" className="btn-primary" data-cursor="hover">
              {t.hero.ctaWork} <span className="arrow">→</span>
            </a>
            <button type="button" className="btn-ghost" data-cursor="hover" onClick={() => setContactOpen(true)}>
              {t.hero.ctaStart}
            </button>
          </div>
        </div>
        <div className="hero-scroll">
          <span>{t.hero.scroll}</span>
          <div className="scroll-line"><span /></div>
        </div>
        <div className="hero-orb" id="heroOrb">
          <HeroVisual />
        </div>
      </section>

      {/* MARQUEE */}
      <div className="marquee" aria-hidden="true">
        <div className="marquee-track">
          {[...t.marquee, ...t.marquee].map((item, i) => (
            <span key={i} style={{ display: "contents" }}>
              <span>{item}</span>
              <span className="sep">⬡</span>
            </span>
          ))}
        </div>
      </div>

      {/* ESTUDIO */}
      <section className="studio" id="estudio">
        <div className="section-head">
          <span className="tag reveal">{t.studio.tag}</span>
          <RevealWords text={t.studio.h2} />
        </div>
        <div className="studio-grid">
          <p className="studio-lead reveal">{t.studio.lead}</p>
          <div className="studio-stats">
            <div className="stat reveal"><span className="num" data-count="120">1</span><span className="plus">+</span><p>{t.studio.stats[0]}</p></div>
            <div className="stat reveal"><span className="num" data-count="45">1</span><span className="plus">+</span><p>{t.studio.stats[1]}</p></div>
            <div className="stat reveal"><span className="num" data-count="98">1</span><span className="plus">%</span><p>{t.studio.stats[2]}</p></div>
            <div className="stat reveal"><span className="num" data-count="7">1</span><span className="plus">+</span><p>{t.studio.stats[3]}</p></div>
          </div>
        </div>
      </section>

      {/* TRABAJO / PORTAFOLIO */}
      <Portfolio />

      {/* SERVICIOS */}
      <section className="services" id="servicios">
        <div className="section-head">
          <span className="tag reveal">{t.services.tag}</span>
          <RevealWords text={t.services.h2} />
        </div>
        <div className="services-list">
          {t.services.items.map((s, i) => (
            <article className="service reveal" data-cursor="hover" key={i}>
              <span className="service-num">{String(i + 1).padStart(2, "0")}</span>
              <div className="service-main">
                <h3>{s.title}</h3>
                <p>{s.desc}</p>
              </div>
              <ul className="service-tags">
                {s.tags.map((tag) => (
                  <li key={tag}>{tag}</li>
                ))}
              </ul>
              <span className="service-arrow">↗</span>
            </article>
          ))}
        </div>
      </section>

      {/* PROCESO */}
      <section className="process">
        <div className="section-head">
          <span className="tag reveal">{t.process.tag}</span>
          <RevealWords text={t.process.h2} />
        </div>
        <div className="process-grid">
          {t.process.steps.map((step, i) => (
            <div className="step reveal" key={i}>
              <span>{String(i + 1).padStart(2, "0")}</span>
              <h4>{step.title}</h4>
              <p>{step.desc}</p>
            </div>
          ))}
        </div>
      </section>

      {/* CTA */}
      <section className="cta" id="contacto">
        <div className="cta-card">
          <div className="cta-text">
            <span className="tag reveal">{t.cta.tag}</span>
            <h2 className="cta-title">
              <span className="line"><span>{t.cta.t1}</span></span>
              <span className="line"><span>{t.cta.t2}</span></span>
            </h2>
            <p className="reveal">{t.cta.p}</p>
          </div>
          <button type="button" className="btn-primary btn-on-brand big reveal" data-cursor="hover" onClick={() => setContactOpen(true)}>
            {t.hero.ctaStart} <span className="arrow">→</span>
          </button>
        </div>
      </section>

      {/* FOOTER */}
      <footer className="footer">
        <div className="footer-top">
          <a href="#inicio" className="brand footer-brand" data-cursor="hover">
            <img className="brand-logo" src="/logo.png" alt="Krealab" />
          </a>
          <div className="footer-cols">
            <div className="footer-col">
              <h5>{t.footer.navega}</h5>
              <a href="#inicio" data-cursor="hover">{t.nav.inicio}</a>
              <a href="#estudio" data-cursor="hover">{t.nav.estudio}</a>
              <a href="#trabajo" data-cursor="hover">{t.nav.trabajo}</a>
              <a href="#servicios" data-cursor="hover">{t.nav.servicios}</a>
            </div>
            <div className="footer-col">
              <h5>{t.footer.social}</h5>
              <a href="#" data-cursor="hover">LinkedIn</a>
              <a href="#" data-cursor="hover">Instagram</a>
              <a href="#" data-cursor="hover">Behance</a>
              <a href="#" data-cursor="hover">X / Twitter</a>
            </div>
            <div className="footer-col">
              <h5>{t.footer.contacto}</h5>
              <a href="mailto:ventas@somoskrealab.com" data-cursor="hover">ventas@somoskrealab.com</a>
              <a href="tel:+584121698252" data-cursor="hover">+58 412-1698252</a>
            </div>
          </div>
        </div>
        <div className="footer-bottom">
          <p>© <span id="year" /> {t.footer.copy}</p>
          <button className="go-up" data-cursor="hover" onClick={goUp}>
            {t.footer.up} ↑
          </button>
        </div>
      </footer>
      <ContactModal open={contactOpen} onClose={() => setContactOpen(false)} />
    </>
  );
}
