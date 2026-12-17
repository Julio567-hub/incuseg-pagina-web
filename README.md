# INCUSEG — Sitio web (Laravel 13)

Sitio corporativo de INCUSEG en Laravel con Blade. No necesita Node ni Vite: el CSS y el JS están en `public/assets`.

## Requisitos

- PHP **8.3 o superior** (Laravel 13 no funciona con 8.1/8.2)
- Composer
- MySQL (el de Laragon sirve)

## Instalar en Laragon (primera vez)

```bash
# 1. Copia la carpeta a C:\laragon\www\incuseg-web y abre la Terminal de Laragon
cd C:\laragon\www\incuseg-web

# 2. Dependencias, .env, clave y tablas en un solo comando
composer run setup
```

`composer run setup` hace: `composer install` → copia `.env.example` a `.env` → `php artisan key:generate` → `php artisan migrate`.
Si pregunta si quiere crear la base `incuseg_web`, responde **yes**.

3. Laragon → **Menu → Reload** (o *Stop* / *Start All*) para que cree el dominio.
4. Abre **http://incuseg-web.test**

> Laragon apunta solo a la carpeta `public/`, no hay que configurar nada más.

## Dónde se cambia cada cosa

| Qué | Dónde |
|---|---|
| Correo, teléfono, WhatsApp, dirección, coordenadas, URL del portal | `.env` → variables `INCUSEG_*` |
| Cifras (+13, +20.000…), textos de servicios, pilares, proceso | `config/incuseg.php` |
| Íconos | `config/icons.php` (uso: `<x-icon name="shield" />`) |
| Rutas | `routes/web.php` |
| Plantilla general, header, footer | `resources/views/layouts/app.blade.php`, `resources/views/partials/` |
| Páginas | `resources/views/pages/` |
| Colores, tipografías | `public/assets/css/styles.css` → `:root` |
| Fotos reales | `public/assets/img/fotos/` |

> Si cambias el `.env` o `config/` y no ves el cambio: `php artisan config:clear`

### Fotos
Copia JPG/WebP en `public/assets/img/fotos/` con estos nombres y reemplazan solas a los fondos provisionales:
`hero`, `custodia-armada`, `sellos-satelitales`, `verificacion360`, `corporacion360`, `seguridad-fisica`, `nosotros`, `tecnologia`, `contacto`, `portal`.

### Agregar un servicio
Copia un bloque dentro de `services` en `config/incuseg.php` con una clave nueva (ej. `'escoltas'`).
La página `/soluciones/escoltas`, el menú, el footer y el formulario se actualizan solos.

## Formulario de contacto

- Valida en servidor (`app/Http/Requests/ContactRequest.php`), tiene CSRF, honeypot anti-bots y límite de 3 envíos por minuto.
- Cada mensaje se guarda en la tabla **`contact_messages`** (puedes verla en HeidiSQL de Laragon).
- Además envía un correo a `INCUSEG_MAIL_TO`. Con `MAIL_MAILER=log` (local) el correo no sale: queda escrito en `storage/logs/laravel.log`.
  Para enviarlo de verdad, configura SMTP en `.env`:
  ```
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.tu-proveedor.com
  MAIL_PORT=587
  MAIL_USERNAME=usuario
  MAIL_PASSWORD=clave
  MAIL_SCHEME=tls
  ```

## Portal de clientes y administración

| URL | Quién | Qué hace |
|---|---|---|
| `/login` | todos | Inicio de sesión (5 intentos fallidos → bloqueo temporal) |
| `/portal` | cliente | Resumen, sus operaciones, detalle y descarga de reportes |
| `/portal/perfil` | todos | Datos de la cuenta y cambio de contraseña |
| `/admin` | admin | Resumen general |
| `/admin/clientes` | admin | Crear clientes, activar/desactivar acceso, cambiar contraseña |
| `/admin/operaciones` | admin | Registrar operaciones, cambiar estado, subir documentos |
| `/admin/mensajes` | admin | Mensajes del formulario de contacto |

**Primer administrador** (no hay registro público):
```bash
php artisan incuseg:admin
```

**Datos de prueba (solo local):**
```bash
php artisan db:seed
# admin@incuseg.test / Admin12345   ·   cliente@incuseg.test / Cliente12345
```

- Cada cliente ve **solo sus** operaciones y documentos (`app/Policies/OperationPolicy.php`).
- Los documentos se guardan en `storage/app/private/operaciones/` (no accesibles por URL directa); se descargan solo a través del portal, previa verificación.
- Si se desactiva un cliente, pierde la sesión en su siguiente clic.
- Estados de operación: `app/Enums/OperationStatus.php`.

## Pruebas

```bash
php artisan test
```
Revisan que abran todas las páginas, el 404, el guardado del formulario, la validación y el honeypot (usa SQLite en memoria, no toca tu base).

## Pendiente antes de publicar

1. Logo oficial en `public/assets/img/logo-mark.svg`.
2. Validar las cifras de `config/incuseg.php` (o `'show' => false`).
3. Completar `INCUSEG_PHONE`, `INCUSEG_WHATSAPP`, `INCUSEG_ADDRESS` en `.env`.
4. `INCUSEG_PORTAL_URL` → el login de la plataforma.
5. En producción: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://incuseg.com`, y después
   `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
