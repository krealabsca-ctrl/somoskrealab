"use client";

import { useEffect } from "react";
import Portfolio from "@/components/Portfolio";
import RevealWords from "@/components/RevealWords";
import { useLang } from "@/components/LanguageProvider";
import { LANGS } from "@/lib/i18n";

export default function Home() {
  const { lang, setLang, t } = useLang();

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
          let n = 0;
          const step = target / 50;
          const run = () => {
            n += step;
            if (n >= target) {
              el.textContent = String(target);
              return;
            }
            el.textContent = String(Math.floor(n));
            requestAnimationFrame(run);
          };
          run();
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
      if (orb) orb.style.transform = `translateY(-50%) translate(${x}px,${y}px)`;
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
        <div className="loader-logo">
          <span className="loader-k">K</span>
          <span className="loader-rest">REA</span>
          <span className="loader-lab">LAB</span>
        </div>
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
          <span className="brand-k">K</span>
          <span className="brand-rea">REA</span>
          <span className="brand-lab">LAB</span>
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
          <a href="#contacto" className="btn-chat" data-cursor="hover">
            <span className="dot" /> {t.nav.chat}
          </a>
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
            <a href="#contacto" className="btn-ghost" data-cursor="hover">
              {t.hero.ctaStart}
            </a>
          </div>
        </div>
        <div className="hero-scroll">
          <span>{t.hero.scroll}</span>
          <div className="scroll-line"><span /></div>
        </div>
        <div className="hero-orb" id="heroOrb">
          <div className="orb-ring" />
          <div className="orb-ring r2" />
          <div className="orb-core" />
          <div className="orb-hex">⬡</div>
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
            <div className="stat reveal"><span className="num" data-count="120">0</span><span className="plus">+</span><p>{t.studio.stats[0]}</p></div>
            <div className="stat reveal"><span className="num" data-count="45">0</span><span className="plus">+</span><p>{t.studio.stats[1]}</p></div>
            <div className="stat reveal"><span className="num" data-count="98">0</span><span className="plus">%</span><p>{t.studio.stats[2]}</p></div>
            <div className="stat reveal"><span className="num" data-count="7">0</span><span className="plus">+</span><p>{t.studio.stats[3]}</p></div>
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
        <span className="tag reveal">{t.cta.tag}</span>
        <h2 className="cta-title">
          <span className="line"><span>{t.cta.t1}</span></span>
          <span className="line"><span>{t.cta.t2}<em>.</em></span></span>
        </h2>
        <p className="reveal">{t.cta.p}</p>
        <div className="cta-actions reveal">
          <a href="mailto:krealabsca@gmail.com" className="btn-primary big" data-cursor="hover">
            {t.cta.chat} <span className="arrow">→</span>
          </a>
          <a href="#" className="btn-ghost big" data-cursor="hover">
            {t.cta.meet}
          </a>
        </div>
        <div className="cta-mail reveal">
          <span>{t.cta.mailLabel}</span>
          <a href="mailto:krealabsca@gmail.com">krealabsca@gmail.com</a>
        </div>
      </section>

      {/* FOOTER */}
      <footer className="footer">
        <div className="footer-top">
          <a href="#inicio" className="brand footer-brand" data-cursor="hover">
            <span className="brand-k">K</span>
            <span className="brand-rea">REA</span>
            <span className="brand-lab">LAB</span>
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
              <a href="mailto:krealabsca@gmail.com" data-cursor="hover">krealabsca@gmail.com</a>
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
    </>
  );
}
