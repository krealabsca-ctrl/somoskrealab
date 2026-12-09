"use client";

import { useEffect, useRef, useState } from "react";
import {
  CATEGORY_LABEL,
  Category,
  Project,
  loadProjects,
  resizeImage,
  saveProjects,
} from "@/lib/portfolio";
import { useLang } from "@/components/LanguageProvider";
import RevealWords from "@/components/RevealWords";

type Filter = "all" | Category;

const EMPTY_FORM = {
  title: "",
  client: "",
  category: "Branding" as Category,
  year: "",
  desc: "",
};

export default function Portfolio() {
  const { t } = useLang();
  const [items, setItems] = useState<Project[]>([]);
  const [filter, setFilter] = useState<Filter>("all");
  const [adminOpen, setAdminOpen] = useState(false);
  const [form, setForm] = useState(EMPTY_FORM);
  const [pendingImg, setPendingImg] = useState("");
  // "" = mostrar el texto por defecto en el idioma actual; cualquier otro valor es un estado puntual.
  const [fileHint, setFileHint] = useState("");
  const fileRef = useRef<HTMLInputElement>(null);
  const importRef = useRef<HTMLInputElement>(null);

  const FILTERS: { key: Filter; label: string }[] = [
    { key: "all", label: t.work.filterAll },
    { key: "Branding", label: CATEGORY_LABEL.Branding },
    { key: "Web", label: CATEGORY_LABEL.Web },
    { key: "Marketing", label: CATEGORY_LABEL.Marketing },
    { key: "3D", label: CATEGORY_LABEL["3D"] },
  ];

  // Cargar desde localStorage al montar (evita mismatch de hidratación).
  useEffect(() => {
    setItems(loadProjects());
  }, []);

  // Persistir y bloquear scroll del body con el panel abierto.
  function persist(next: Project[]) {
    setItems(next);
    saveProjects(next);
  }

  useEffect(() => {
    document.body.style.overflow = adminOpen ? "hidden" : "";
    return () => {
      document.body.style.overflow = "";
    };
  }, [adminOpen]);

  useEffect(() => {
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") setAdminOpen(false);
    };
    window.addEventListener("keydown", onKey);
    return () => window.removeEventListener("keydown", onKey);
  }, []);

  const visible = filter === "all" ? items : items.filter((i) => i.category === filter);

  async function onImage(e: React.ChangeEvent<HTMLInputElement>) {
    const file = e.target.files?.[0];
    if (!file) return;
    setFileHint(t.admin.processing + " " + file.name + "…");
    try {
      const dataUrl = await resizeImage(file);
      setPendingImg(dataUrl);
      setFileHint(file.name + " ✓");
    } catch {
      setFileHint(t.admin.processError);
    }
  }

  function resetForm() {
    setForm(EMPTY_FORM);
    setPendingImg("");
    if (fileRef.current) fileRef.current.value = "";
    setFileHint("");
  }

  function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    const title = form.title.trim();
    if (!title) return;
    const item: Project = {
      id: "p" + Date.now(),
      title,
      client: form.client.trim(),
      category: form.category,
      year: form.year.trim(),
      desc: form.desc.trim(),
      img: pendingImg,
    };
    persist([item, ...items]);
    resetForm();
  }

  function removeItem(id: string) {
    persist(items.filter((i) => i.id !== id));
  }

  function exportJSON() {
    const blob = new Blob([JSON.stringify(items, null, 2)], { type: "application/json" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = "krealab-portafolio.json";
    a.click();
    URL.revokeObjectURL(a.href);
  }

  function importJSON(e: React.ChangeEvent<HTMLInputElement>) {
    const file = e.target.files?.[0];
    if (!file) return;
    const r = new FileReader();
    r.onload = () => {
      try {
        const data = JSON.parse(r.result as string);
        if (!Array.isArray(data)) throw new Error("not array");
        persist(data as Project[]);
        alert(t.admin.importedPre + data.length + t.admin.importedPost);
      } catch {
        alert(t.admin.invalid);
      }
    };
    r.readAsText(file);
    if (importRef.current) importRef.current.value = "";
  }

  return (
    <section className="work" id="trabajo">
      <div className="section-head work-head">
        <div>
          <span className="tag reveal">{t.work.tag}</span>
          <RevealWords text={t.work.h2} />
        </div>
        <div className="work-head-right reveal">
          <p>{t.work.intro}</p>
          <button className="btn-admin" data-cursor="hover" onClick={() => setAdminOpen(true)}>
            {t.work.admin}
          </button>
        </div>
      </div>

      <div className="work-filters">
        {FILTERS.map((f) => (
          <button
            key={f.key}
            className={"filter" + (filter === f.key ? " active" : "")}
            data-cursor="hover"
            onClick={() => setFilter(f.key)}
          >
            {f.label}
          </button>
        ))}
      </div>

      <div className="work-grid">
        {visible.length === 0 ? (
          <div className="work-empty">
            {t.work.emptyTitle}
            <br />
            {t.work.emptyUseA}
            <strong>{t.work.admin}</strong>
            {t.work.emptyUseB}
          </div>
        ) : (
          visible.map((i) => (
            <article className="work-card" key={i.id}>
              {i.img ? (
                <div className="thumb" style={{ backgroundImage: `url('${i.img}')` }} />
              ) : (
                <div className="thumb placeholder">
                  <span>{(i.title || "?").charAt(0)}</span>
                </div>
              )}
              <button className="del" title={t.admin.delete} onClick={() => removeItem(i.id)}>
                ✕
              </button>
              <div className="overlay">
                <span className="cat">{CATEGORY_LABEL[i.category]}</span>
                <h3>{i.title}</h3>
                <p className="meta">
                  {i.client}
                  {i.client && i.year ? " · " : ""}
                  {i.year}
                </p>
                <p className="desc">{i.desc}</p>
              </div>
            </article>
          ))
        )}
      </div>

      {adminOpen && (
        <div className="admin-overlay" onClick={(e) => e.target === e.currentTarget && setAdminOpen(false)}>
          <div className="admin-panel">
            <div className="admin-head">
              <h3>{t.admin.title}</h3>
              <button className="admin-close" aria-label={t.admin.close} onClick={() => setAdminOpen(false)}>
                ✕
              </button>
            </div>
            <p className="admin-note">
              {t.admin.noteA}
              <strong>{t.admin.noteStrong}</strong>
              {t.admin.noteB}
            </p>

            <form className="admin-form" onSubmit={onSubmit}>
              <div className="admin-row">
                <label>
                  {t.admin.fTitle}
                  <input
                    type="text"
                    placeholder={t.admin.fTitlePh}
                    required
                    value={form.title}
                    onChange={(e) => setForm({ ...form, title: e.target.value })}
                  />
                </label>
                <label>
                  {t.admin.fClient}
                  <input
                    type="text"
                    placeholder={t.admin.fClientPh}
                    value={form.client}
                    onChange={(e) => setForm({ ...form, client: e.target.value })}
                  />
                </label>
              </div>
              <div className="admin-row">
                <label>
                  {t.admin.fCategory}
                  <select
                    value={form.category}
                    onChange={(e) => setForm({ ...form, category: e.target.value as Category })}
                  >
                    <option value="Branding">{CATEGORY_LABEL.Branding}</option>
                    <option value="Web">{CATEGORY_LABEL.Web}</option>
                    <option value="Marketing">{CATEGORY_LABEL.Marketing}</option>
                    <option value="3D">{CATEGORY_LABEL["3D"]}</option>
                  </select>
                </label>
                <label>
                  {t.admin.fYear}
                  <input
                    type="text"
                    placeholder={t.admin.fYearPh}
                    value={form.year}
                    onChange={(e) => setForm({ ...form, year: e.target.value })}
                  />
                </label>
              </div>
              <label>
                {t.admin.fDesc}
                <textarea
                  rows={2}
                  placeholder={t.admin.fDescPh}
                  value={form.desc}
                  onChange={(e) => setForm({ ...form, desc: e.target.value })}
                />
              </label>
              <label className="file-label">
                {t.admin.fImage}
                <input ref={fileRef} type="file" accept="image/*" onChange={onImage} />
                <span className="file-hint">{fileHint || t.admin.fileHint}</span>
              </label>
              {pendingImg && (
                <div className="admin-preview">
                  {/* eslint-disable-next-line @next/next/no-img-element */}
                  <img src={pendingImg} alt="preview" />
                </div>
              )}
              <div className="admin-actions">
                <button type="submit" className="btn-primary">
                  {t.admin.save}
                </button>
                <button type="button" className="btn-ghost" onClick={resetForm}>
                  {t.admin.clear}
                </button>
              </div>
            </form>

            <div className="admin-list-head">
              <h4>{t.admin.saved} ({items.length})</h4>
              <div className="admin-io">
                <button className="io-btn" data-cursor="hover" onClick={exportJSON}>
                  {t.admin.exportBtn}
                </button>
                <label className="io-btn" data-cursor="hover">
                  {t.admin.importBtn}
                  <input ref={importRef} type="file" accept="application/json" hidden onChange={importJSON} />
                </label>
              </div>
            </div>

            <div className="admin-list">
              {items.length === 0 ? (
                <p style={{ color: "var(--muted)", fontSize: ".9rem" }}>{t.admin.none}</p>
              ) : (
                items.map((i) => (
                  <div className="admin-item" key={i.id}>
                    {i.img ? (
                      <div className="ai-thumb" style={{ backgroundImage: `url('${i.img}')` }} />
                    ) : (
                      <div className="ai-thumb ph">{(i.title || "?").charAt(0)}</div>
                    )}
                    <div className="ai-info">
                      <b>{i.title}</b>
                      <small>
                        {CATEGORY_LABEL[i.category]} · {i.client || "—"} · {i.year || "—"}
                      </small>
                    </div>
                    <button className="ai-del" title={t.admin.delete} onClick={() => removeItem(i.id)}>
                      🗑
                    </button>
                  </div>
                ))
              )}
            </div>
          </div>
        </div>
      )}
    </section>
  );
}
