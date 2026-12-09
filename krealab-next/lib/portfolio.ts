export type Category = "Branding" | "Web" | "Marketing" | "3D";

export interface Project {
  id: string;
  title: string;
  client: string;
  category: Category;
  year: string;
  desc: string;
  img: string; // dataURL or empty
}

export const STORAGE_KEY = "krealab_portfolio_v1";

export const SEED: Project[] = [
  { id: "s1", title: "Nova Identity", client: "Nova Tech", category: "Branding", year: "2025", desc: "Sistema de marca completo para una startup de IA.", img: "" },
  { id: "s2", title: "Razer Store", client: "Razer", category: "Web", year: "2025", desc: "E-commerce de alto rendimiento con animaciones.", img: "" },
  { id: "s3", title: "Themis App", client: "Themis Legal", category: "Web", year: "2024", desc: "App móvil para gestión de casos legales.", img: "" },
  { id: "s4", title: "AEVA Launch", client: "AEVA", category: "Marketing", year: "2025", desc: "Campaña de lanzamiento multicanal.", img: "" },
  { id: "s5", title: "CHR Tower", client: "CHR Innovations", category: "3D", year: "2024", desc: "Visualización arquitectónica fotorrealista.", img: "" },
  { id: "s6", title: "Profit Saloon", client: "Profit", category: "Branding", year: "2025", desc: "Identidad visual para barbería premium.", img: "" },
];

export const CATEGORY_LABEL: Record<Category, string> = {
  Branding: "Branding",
  Web: "Web & Apps",
  Marketing: "Marketing",
  "3D": "3D",
};

export function loadProjects(): Project[] {
  if (typeof window === "undefined") return SEED;
  try {
    const raw = window.localStorage.getItem(STORAGE_KEY);
    return raw ? (JSON.parse(raw) as Project[]) : SEED;
  } catch {
    return SEED;
  }
}

export function saveProjects(data: Project[]): void {
  try {
    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
  } catch {
    alert("Almacenamiento lleno. Exporta y elimina algunos proyectos con imágenes grandes.");
  }
}

/** Lee un archivo de imagen, lo redimensiona y devuelve un dataURL JPEG. */
export function resizeImage(file: File, maxW = 1200, quality = 0.82): Promise<string> {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = () => {
        const scale = Math.min(1, maxW / img.width);
        const canvas = document.createElement("canvas");
        canvas.width = img.width * scale;
        canvas.height = img.height * scale;
        const ctx = canvas.getContext("2d");
        if (!ctx) return reject(new Error("no ctx"));
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        resolve(canvas.toDataURL("image/jpeg", quality));
      };
      img.onerror = reject;
      img.src = reader.result as string;
    };
    reader.onerror = reject;
    reader.readAsDataURL(file);
  });
}
