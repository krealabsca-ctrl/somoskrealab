# Krealab — Sitio web en Laravel

Reemplaza la versión Next.js/Vercel. Corre en el mismo cPanel donde ya despliegas, con PHP + MySQL.

- Sitio público en **ES / EN / PT** (`/`, `/en`, `/pt`), mismo diseño y animaciones.
- **Portafolio de solo lectura** para el público. Se administra desde un **panel con login** (`/panel`).
- **Formulario de contacto blindado** que guarda cada mensaje en la base de datos y lo envía a ventas@somoskrealab.com.

## Requisitos
PHP 8.2 o superior (con las extensiones `gd`, `mbstring`, `pdo_mysql`, `fileinfo`), Composer y MySQL. Todo eso viene en cPanel.

## Probar en tu Mac
```bash
cd krealab-laravel
composer install
cp .env.local.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed          # crea tablas + 6 proyectos de ejemplo
php artisan krealab:admin tu@correo.com
php artisan test                    # 19 pruebas de seguridad y funcionamiento
php artisan serve                   # http://127.0.0.1:8000  ·  panel: /panel/login
```

## Subir a cPanel
1. **Base de datos:** cPanel → *MySQL Databases*: crea la base, el usuario y dale todos los permisos.
2. **Correo:** crea `no-reply@somoskrealab.com` en *Email Accounts* (lo usa el formulario para enviar).
3. **Código:** por SSH, en la carpeta del sitio:
   ```bash
   cd krealab-laravel
   composer install --no-dev --optimize-autoloader
   cp .env.example .env      # rellena DB_*, MAIL_PASSWORD y APP_URL
   php artisan key:generate
   php artisan migrate --force --seed
   php artisan krealab:admin ventas@somoskrealab.com
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   chmod -R 775 storage bootstrap/cache public/uploads
   ```
4. **Document root:** en cPanel → *Domains*, apunta el dominio a `.../krealab-laravel/public`.
   Si tu dominio principal no lo permite, usa `deploy/htaccess-raiz-public_html` como `.htaccess` de `public_html`.
5. **Despliegue automático:** copia `deploy/github-deploy.yml` a `.github/workflows/deploy.yml`.
6. **Cron** (opcional, borra mensajes de más de 2 años): `* * * * * cd /ruta/krealab-laravel && php artisan schedule:run >/dev/null 2>&1`

## Panel de administración
- Entrada: `https://somoskrealab.com/panel/login` (cambia `ADMIN_PATH` en `.env` para esconderla).
- **No hay registro público.** Los administradores solo se crean por terminal con `php artisan krealab:admin`.
- Portafolio: crear, editar, eliminar (con confirmación), publicar/ocultar, destacar y ordenar con flechas. Vista previa en vivo de la tarjeta.
- Mensajes: bandeja con todo lo que llega del formulario, aunque el correo falle.
- Seguridad: cambiar contraseña (cierra las otras sesiones).

## Qué protege a qué
| Riesgo | Protección |
|---|---|
| Cualquiera borra o crea proyectos | Rutas del panel detrás de login, sesión regenerada al entrar, cierre de otras sesiones al cambiar clave |
| Fuerza bruta al login | 5 intentos/min por IP y 20/h por correo, intentos fallidos al log |
| CSRF | Token de Laravel en todos los formularios (incluido el de contacto) |
| Spam en el formulario | Honeypot, trampa de tiempo firmada, límite 5/10 min por IP + 3/h por correo + 60/h global, filtro de enlaces, Turnstile opcional |
| Inyección de cabeceras en el correo | Campos de una línea sin saltos ni caracteres de control; correo armado con Mailable |
| XSS | Blade escapa todo; CSP sin scripts en línea; enlaces solo `http(s)` |
| Subir un PHP disfrazado de imagen | Se valida el contenido real, se **re-codifica** la imagen con GD (borra EXIF/payloads), nombre aleatorio, y `uploads/.htaccess` impide ejecutar nada |
| SQL injection | Eloquent con parámetros enlazados; búsquedas con comodines escapados |
| Clickjacking / sniffing | `X-Frame-Options: DENY`, `frame-ancestors 'none'`, `nosniff`, HSTS en producción |
| Fugas de errores | `APP_DEBUG=false` en producción, sesiones cifradas y cookies `Secure`/`HttpOnly` |

## Turnstile (captcha invisible, opcional)
Crea un sitio gratis en Cloudflare → Turnstile y pon `TURNSTILE_SITE_KEY` y `TURNSTILE_SECRET_KEY` en `.env`. Se activa solo.

## Editar textos
Todos los textos públicos están en `lang/es/site.php`, `lang/en/site.php` y `lang/pt/site.php`.
