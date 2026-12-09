import type { Metadata } from "next";
import { Sora, Space_Grotesk } from "next/font/google";
import "./globals.css";
import { LanguageProvider } from "@/components/LanguageProvider";

const sora = Sora({
  subsets: ["latin"],
  weight: ["300", "400", "600", "700", "800"],
  variable: "--font-sora",
  display: "swap",
});

const spaceGrotesk = Space_Grotesk({
  subsets: ["latin"],
  weight: ["400", "500", "700"],
  variable: "--font-space",
  display: "swap",
});

export const metadata: Metadata = {
  title: "Krealab — Agencia Digital · Creamos, diseñamos, lanzamos",
  description:
    "Krealab es un laboratorio creativo digital. Identidad de marca, desarrollo web y apps, marketing y visualización 3D. Tu historia construye nuestra historia.",
  openGraph: {
    title: "Krealab — Laboratorio Creativo Digital",
    description:
      "Identidad de marca, desarrollo web y apps, marketing y visualización 3D.",
    type: "website",
  },
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="es" className={`${sora.variable} ${spaceGrotesk.variable}`}>
      <body>
        <LanguageProvider>{children}</LanguageProvider>
      </body>
    </html>
  );
}
