<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

/**
 * Artículos iniciales del blog, con sus portadas.
 * Es seguro ejecutarlo varias veces: no duplica artículos ni pisa los que
 * ya editaste; solo agrega la portada si el artículo no tiene una.
 *
 *   php artisan db:seed --class=BlogSeeder --force
 */
class BlogSeeder extends Seeder
{
    private const COVERS_DIR = 'uploads/blog';

    /** URLs que cambiaron: la vieja se renombra a la nueva (y redirige con 301, ver config/krealab.php). */
    private const RENAMED = [
        'inteligencia-artificial-para-pymes-guia-practica' => 'inteligencia-artificial-para-pymes-en-venezuela',
        'transformacion-digital-paso-a-paso' => 'transformacion-digital-en-venezuela-paso-a-paso',
    ];

    public function run(): void
    {
        foreach (self::RENAMED as $old => $new) {
            if (! Post::where('slug', $new)->exists()) {
                Post::where('slug', $old)->update(['slug' => $new]);
            }
        }

        foreach ($this->posts() as $i => $p) {
            $cover = $this->copyCover($p['slug']);
            $post = Post::where('slug', $p['slug'])->first();
            $content = $this->content($p, $cover);

            if ($post) {
                // Si nadie lo editó desde el panel, se actualiza con la última versión.
                if ($post->updated_at->equalTo($post->created_at)) {
                    $post->timestamps = false;
                    $post->forceFill($content + ['updated_at' => $post->created_at])->save();
                } elseif (! $post->cover_path && $cover) {
                    $post->update(['cover_path' => $cover, 'cover_alt' => $p['cover_alt']]);
                }

                continue;
            }

            Post::create($content + [
                'is_published' => true,
                // Uno cada dos días, el más reciente primero en la lista.
                'published_at' => now()->subDays((count($this->posts()) - $i) * 2),
            ]);
        }
    }

    private function content(array $p, ?string $cover): array
    {
        return [
                'slug' => $p['slug'],
                'title' => $p['title'],
                'category' => $p['category'],
                'excerpt' => $p['excerpt'],
                'body' => trim(file_get_contents(__DIR__.'/blog/'.$p['file'])),
                'cover_path' => $cover,
                'cover_alt' => $p['cover_alt'],
                'meta_title' => $p['meta_title'],
                'meta_description' => $p['meta_description'],
                'focus_keyword' => $p['focus_keyword'],
                'tags' => $p['tags'],
        ];
    }

    /** Copia la portada a public/uploads/blog (carpeta ignorada por git) y devuelve la ruta. */
    private function copyCover(string $slug): ?string
    {
        $src = __DIR__.'/blog/covers/'.$slug.'.webp';
        if (! is_file($src)) {
            return null;
        }
        $dir = public_path(self::COVERS_DIR);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $rel = self::COVERS_DIR.'/'.$slug.'.webp';
        if (! is_file(public_path($rel))) {
            copy($src, public_path($rel));
            @chmod(public_path($rel), 0644);
        }

        return $rel;
    }

    private function posts(): array
    {
        return [
            [
                'file' => 'transformacion-digital.md',
                'slug' => 'transformacion-digital-en-venezuela-paso-a-paso',
                'title' => 'Transformación digital en Venezuela: guía paso a paso para empresas',
                'category' => 'transformacion',
                'excerpt' => 'Seis pasos para digitalizar tu empresa sin perder el rumbo: datos ordenados, web que convierte, automatización e inteligencia artificial.',
                'meta_title' => 'Transformación digital en Venezuela: guía paso a paso',
                'meta_description' => 'Guía de transformación digital para empresas en Venezuela: diagnóstico, datos, web, automatización, inteligencia artificial y medición en 6 pasos.',
                'focus_keyword' => 'transformación digital',
                'tags' => 'transformación digital, Venezuela, automatización, desarrollo web, inteligencia artificial',
                'cover_alt' => 'Ruta de transformación digital: datos, web, automatización e IA',
            ],
            [
                'file' => 'web.md',
                'slug' => 'pagina-web-para-empresas-en-venezuela',
                'title' => 'Página web para empresas en Venezuela: qué debe tener para vender y aparecer en Google',
                'category' => 'desarrollo',
                'excerpt' => 'Velocidad, confianza, WhatsApp y SEO local: lo que diferencia una web que vende de un simple folleto digital, y qué preguntar antes de contratar.',
                'meta_title' => 'Página web para empresas en Venezuela que vende',
                'meta_description' => 'Qué debe tener la página web de tu empresa en Venezuela para vender y posicionar en Google: velocidad, confianza, SEO técnico y SEO local.',
                'focus_keyword' => 'página web para empresas en Venezuela',
                'tags' => 'diseño web, desarrollo web, SEO, Venezuela, SEO local',
                'cover_alt' => 'Sitio web empresarial rápido con puntaje de velocidad 98 y primer lugar en Google',
            ],
            [
                'file' => 'excel.md',
                'slug' => 'de-excel-a-un-sistema-a-medida',
                'title' => '¿Sigues llevando tu negocio en Excel? 7 señales de que necesitas un sistema a medida',
                'category' => 'desarrollo',
                'excerpt' => 'Versiones duplicadas, fórmulas rotas y horas copiando datos: cómo saber si tu empresa ya superó a Excel y cómo migrar sin parar la operación.',
                'meta_title' => 'De Excel a un sistema a medida: 7 señales clave',
                'meta_description' => '7 señales de que tu negocio superó a Excel y cómo migrar a un sistema web a medida con inventario, multimoneda y reportes en tiempo real.',
                'focus_keyword' => 'sistema a medida',
                'tags' => 'sistema a medida, Excel, software, inventario, Venezuela',
                'cover_alt' => 'Hoja de Excel con errores transformándose en un panel de control en tiempo real',
            ],
            [
                'file' => 'whatsapp.md',
                'slug' => 'automatizacion-de-whatsapp-con-ia-para-negocios',
                'title' => 'Automatización de WhatsApp con IA: atiende y vende 24/7 en tu negocio',
                'category' => 'transformacion',
                'excerpt' => 'Un asistente con inteligencia artificial que responde precios, toma pedidos, envía datos de pago y pasa a un humano cuando hace falta.',
                'meta_title' => 'Automatización de WhatsApp con IA para negocios',
                'meta_description' => 'Cómo un asistente de WhatsApp con inteligencia artificial responde, toma pedidos y vende 24/7 para negocios en Venezuela, conectado a tu inventario.',
                'focus_keyword' => 'automatización de WhatsApp',
                'tags' => 'WhatsApp, chatbot, inteligencia artificial, ventas, automatización',
                'cover_alt' => 'Asistente de WhatsApp con IA conectado a inventario, pagos, CRM y facturas',
            ],
            [
                'file' => 'ia-para-pymes.md',
                'slug' => 'inteligencia-artificial-para-pymes-en-venezuela',
                'title' => 'Inteligencia artificial para pymes en Venezuela: guía práctica para empezar',
                'category' => 'ia',
                'excerpt' => 'Cómo encontrar en una tarde las tareas que la IA puede automatizar en tu empresa, ejemplos por área y qué cambia al implementarla en Venezuela.',
                'meta_title' => 'Inteligencia artificial para pymes en Venezuela',
                'meta_description' => 'Guía práctica de inteligencia artificial para pymes en Venezuela: dónde aplicarla, ejemplos por área, costos, tiempos y cómo empezar sin riesgos.',
                'focus_keyword' => 'inteligencia artificial para pymes',
                'tags' => 'inteligencia artificial, pymes, Venezuela, automatización, IA generativa',
                'cover_alt' => 'Red neuronal que conecta procesos de una pyme con más ventas y menos errores',
            ],
            [
                'file' => 'ocr.md',
                'slug' => 'ocr-con-ia-lectura-automatica-de-facturas-y-documentos',
                'title' => 'OCR con IA: lectura automática de facturas, comprobantes y documentos',
                'category' => 'ia',
                'excerpt' => 'Deja de transcribir a mano: la inteligencia artificial lee facturas, comprobantes de pago móvil y cédulas, y envía los datos a tu sistema.',
                'meta_title' => 'OCR con IA: lectura automática de facturas',
                'meta_description' => 'Cómo el OCR con inteligencia artificial lee facturas, comprobantes de pago y documentos, extrae los datos y los integra con tu ERP en segundos.',
                'focus_keyword' => 'OCR con IA',
                'tags' => 'OCR, inteligencia artificial, facturas, automatización, visión computacional',
                'cover_alt' => 'Factura escaneada por IA con sus datos extraídos en formato estructurado',
            ],
            [
                'file' => 'inventario.md',
                'slug' => 'control-de-inventario-con-vision-computacional',
                'title' => 'Control de inventario con visión computacional: conteo automático con cámaras',
                'category' => 'ia',
                'excerpt' => 'Recepción, despachos y estanterías verificados por cámaras con IA: menos conteos manuales y diferencias detectadas en tiempo real.',
                'meta_title' => 'Control de inventario con visión computacional',
                'meta_description' => 'Cómo la visión computacional cuenta inventario con cámaras: recepción, despachos y anaqueles verificados con IA para almacenes y distribuidoras.',
                'focus_keyword' => 'control de inventario con visión computacional',
                'tags' => 'inventario, visión computacional, almacenes, logística, inteligencia artificial',
                'cover_alt' => 'Estantería de almacén con cajas detectadas y contadas automáticamente por IA',
            ],
            [
                'file' => 'cctv.md',
                'slug' => 'camaras-de-seguridad-con-inteligencia-artificial',
                'title' => 'Cámaras de seguridad con inteligencia artificial: de grabar a vigilar en tiempo real',
                'category' => 'ia',
                'excerpt' => 'Zonas restringidas, merodeo, EPP y búsquedas inteligentes: cómo la IA convierte tus cámaras en un sistema que avisa antes del problema.',
                'meta_title' => 'Cámaras de seguridad con inteligencia artificial',
                'meta_description' => 'Cámaras de seguridad con IA: alertas en tiempo real por zonas restringidas, merodeo y EPP, sin falsas alarmas y aprovechando tus cámaras actuales.',
                'focus_keyword' => 'cámaras de seguridad con inteligencia artificial',
                'tags' => 'videovigilancia, cámaras de seguridad, inteligencia artificial, visión computacional, seguridad',
                'cover_alt' => 'Cámara con IA detectando a una persona en zona restringida y enviando una alerta',
            ],
            [
                'file' => 'lpr.md',
                'slug' => 'reconocimiento-de-placas-lpr-en-venezuela',
                'title' => 'Reconocimiento de placas (LPR) en Venezuela: control de acceso automático',
                'category' => 'ia',
                'excerpt' => 'Urbanizaciones, estacionamientos y patios de carga sin cuadernos ni tarjetas: la IA lee cada placa, registra el acceso y abre la barrera.',
                'meta_title' => 'Reconocimiento de placas LPR en Venezuela',
                'meta_description' => 'Reconocimiento automático de placas (LPR/ANPR) para urbanizaciones, estacionamientos y empresas en Venezuela: cómo funciona y qué necesitas.',
                'focus_keyword' => 'reconocimiento de placas',
                'tags' => 'reconocimiento de placas, LPR, ANPR, control de acceso, visión computacional',
                'cover_alt' => 'Cámara leyendo la placa venezolana de un vehículo y autorizando su acceso',
            ],
            [
                'file' => 'vision-computacional-empresas.md',
                'slug' => 'vision-computacional-que-es-y-como-usarla-en-tu-empresa',
                'title' => 'Visión computacional: qué es y cómo usarla en tu empresa',
                'category' => 'ia',
                'excerpt' => 'Control de calidad, conteo, seguridad, placas y OCR: así es como la visión computacional con IA convierte tus cámaras en datos que ahorran dinero.',
                'meta_title' => 'Visión computacional para empresas: guía práctica',
                'meta_description' => 'Qué es la visión computacional, 7 aplicaciones reales en empresas venezolanas, cuánto cuesta implementarla y cómo evitar los errores más comunes.',
                'focus_keyword' => 'visión computacional',
                'tags' => 'visión computacional, inteligencia artificial, visión artificial, automatización, control de calidad',
                'cover_alt' => 'Línea de producción vigilada por IA que detecta cajas, defectos y personal con casco',
            ],
        ];
    }
}
