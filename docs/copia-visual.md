# Guia de implementacion visual para este proyecto

Este documento esta ajustado especificamente para `reserva_taxi`, un proyecto Laravel 12 con Filament 3.3 y Tailwind CSS 4.

El objetivo es mejorar el apartado visual del panel administrativo de Filament y la pantalla de login usando la identidad visual Tocumen, sin romper el build actual de la aplicacion.

## Contexto real del proyecto

- Panel Filament: `app/Providers/Filament/AdminPanelProvider.php`
- ID del panel: `admin`
- Ruta del panel: `/admin`
- Frontend actual: Vite + Tailwind CSS 4 con `@tailwindcss/vite`
- Filament actual: v3.3
- Guia visual existente: `docs/STYLE_GUIDE_TOCUMEN.md`
- Fuentes Gotham disponibles localmente: `public/fonts/fonts/*.otf`

## Decision tecnica importante

No se debe compilar el tema de Filament con el pipeline principal de Vite/Tailwind 4.

Filament 3 usa Tailwind CSS 3 para sus temas. Como este proyecto ya usa Tailwind CSS 4 para `resources/css/app.css`, la forma mas segura es:

1. Mantener Tailwind 4 para la app principal.
2. Crear el tema Filament con el comando oficial.
3. Compilar el tema Filament por separado usando `npx tailwindcss@3`.
4. Registrar el CSS compilado con `->theme(asset(...))`.

No agregues `resources/css/filament/admin/theme.css` al arreglo `input` de `vite.config.js` en este proyecto.

## Resultado esperado

La implementacion debe:

- Aplicar una marca coherente con Taxi Tocumen en el panel.
- Mejorar visualmente el login con fondo institucional, glassmorphism y mejor contraste.
- Cambiar la paleta global de Filament para usar azul Tocumen, azul profundo y amarillo institucional.
- Mantener el layout, espaciado y comportamiento nativo de Filament.
- Evitar cambios de dependencias permanentes en `package.json`.
- Evitar tocar recursos, modelos, migraciones o controladores.

## Paleta recomendada

Usar la paleta ya documentada en `docs/STYLE_GUIDE_TOCUMEN.md`:

```css
:root {
    --tocumen-primary: #001689;
    --tocumen-primary-hover: #000f61;
    --tocumen-deep-blue: #102542;
    --tocumen-blue-soft: #3b49bf;
    --tocumen-accent: #ffb800;
    --tocumen-accent-soft: #f6b82e;
    --tocumen-background: #f3f4f6;
    --tocumen-border: #c1c5c8;
    --tocumen-muted: #5c5f63;
    --tocumen-white: #ffffff;
}
```

## Paso 1: Crear el tema Filament

Ejecuta:

```bash
php artisan make:filament-theme admin --no-interaction
```

Esto debe crear:

- `resources/css/filament/admin/theme.css`
- `resources/css/filament/admin/tailwind.config.js`

Si los archivos ya existen, revisalos antes de usar `--force`.

## Paso 2: Ajustar `resources/css/filament/admin/theme.css`

El archivo debe iniciar con el import oficial de Filament 3, no con directivas antiguas `@tailwind`.

Usa esta estructura base:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';

@config 'tailwind.config.js';

:root {
    --tocumen-primary: #001689;
    --tocumen-primary-hover: #000f61;
    --tocumen-deep-blue: #102542;
    --tocumen-blue-soft: #3b49bf;
    --tocumen-accent: #ffb800;
    --tocumen-accent-soft: #f6b82e;
    --tocumen-background: #f3f4f6;
    --tocumen-border: #c1c5c8;
    --tocumen-muted: #5c5f63;
    --tocumen-white: #ffffff;
    --tocumen-danger: #c8102e;
    --tocumen-danger-soft: #fff1f3;
}

.tocumen-panel-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    min-width: 0;
}

.tocumen-panel-brand__mark {
    display: grid;
    width: 2.25rem;
    height: 2.25rem;
    place-items: center;
    flex: none;
    border-radius: 0.55rem;
    background-color: var(--tocumen-accent);
    color: #111827;
    font-size: 1rem;
    font-weight: 900;
}

.tocumen-panel-brand__copy {
    display: flex;
    min-width: 0;
    flex-direction: column;
    line-height: 1.15;
}

.tocumen-panel-brand__eyebrow {
    color: rgba(255, 255, 255, 0.68);
    font-size: 0.64rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}

.tocumen-panel-brand__name {
    color: var(--tocumen-white);
    font-size: 0.92rem;
    font-weight: 800;
}

.fi-body {
    background-color: var(--tocumen-background);
}

.fi-topbar,
.fi-topbar nav,
.fi-sidebar-header {
    background-color: var(--tocumen-deep-blue) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
}

.fi-topbar .fi-icon-btn,
.fi-sidebar-header .fi-icon-btn {
    color: rgba(255, 255, 255, 0.82) !important;
}

.fi-topbar .fi-icon-btn:hover,
.fi-sidebar-header .fi-icon-btn:hover {
    color: var(--tocumen-white) !important;
    background-color: rgba(255, 255, 255, 0.12) !important;
}

.fi-sidebar {
    background-color: var(--tocumen-white) !important;
    border-color: var(--tocumen-border) !important;
}

.fi-sidebar-item-button[aria-current='page'],
.fi-sidebar-item-button.fi-active,
[data-active='true'] .fi-sidebar-item-button {
    color: var(--tocumen-primary) !important;
    background-color: rgba(0, 22, 137, 0.08) !important;
    box-shadow: inset 3px 0 0 var(--tocumen-accent) !important;
}

.fi-sidebar-item-button[aria-current='page'] .fi-sidebar-item-icon,
.fi-sidebar-item-button.fi-active .fi-sidebar-item-icon,
[data-active='true'] .fi-sidebar-item-icon {
    color: var(--tocumen-primary) !important;
}

.fi-sidebar-item-button:hover {
    color: var(--tocumen-primary-hover) !important;
    background-color: rgba(0, 22, 137, 0.06) !important;
}

.fi-sidebar-group-label {
    color: var(--tocumen-muted) !important;
    font-weight: 700 !important;
}

.fi-header {
    background-color: var(--tocumen-deep-blue) !important;
    border-radius: 0.75rem !important;
    padding: 1rem 1.5rem !important;
}

.fi-header-heading {
    color: var(--tocumen-white) !important;
}

.fi-header-subheading,
.fi-header .fi-breadcrumbs ol li a,
.fi-header .fi-breadcrumbs ol li span {
    color: rgba(255, 255, 255, 0.72) !important;
}

.fi-section {
    background-color: var(--tocumen-white) !important;
    border-color: rgba(193, 197, 200, 0.72) !important;
}

.fi-section-header {
    background-color: rgba(16, 37, 66, 0.96) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
}

.fi-section-header-heading {
    color: var(--tocumen-white) !important;
}

.fi-section-header-description {
    color: rgba(255, 255, 255, 0.72) !important;
}

.fi-btn-color-primary {
    background-color: var(--tocumen-primary) !important;
    border-color: var(--tocumen-primary) !important;
    color: var(--tocumen-white) !important;
}

.fi-btn-color-primary:hover {
    background-color: var(--tocumen-primary-hover) !important;
    border-color: var(--tocumen-primary-hover) !important;
}

.fi-btn-color-warning {
    background-color: var(--tocumen-accent) !important;
    border-color: var(--tocumen-accent) !important;
    color: #111827 !important;
}

.fi-btn-color-warning:hover {
    background-color: var(--tocumen-accent-soft) !important;
    border-color: var(--tocumen-accent-soft) !important;
}

.fi-ta-header-toolbar {
    background-color: var(--tocumen-deep-blue) !important;
}

.fi-ta-header-toolbar .fi-input-wrp {
    background-color: rgba(255, 255, 255, 0.12) !important;
    border-color: rgba(255, 255, 255, 0.28) !important;
}

.fi-ta-header-toolbar .fi-input,
.fi-ta-header-toolbar .fi-input::placeholder {
    color: var(--tocumen-white) !important;
}

.fi-ta-table thead tr,
.fi-ta-header-cell {
    background-color: var(--tocumen-primary) !important;
}

.fi-ta-header-cell,
.fi-ta-header-cell-label {
    color: var(--tocumen-white) !important;
}

.fi-ta-row:hover > .fi-ta-cell {
    background-color: rgba(0, 22, 137, 0.05) !important;
}

.fi-input-wrp:focus-within,
.fi-select-input:focus,
.fi-textarea:focus {
    border-color: var(--tocumen-primary) !important;
    --tw-ring-color: rgba(255, 184, 0, 0.34) !important;
}

.fi-badge-color-primary,
.fi-badge-color-info {
    background-color: rgba(0, 22, 137, 0.1) !important;
    color: var(--tocumen-primary) !important;
}

.fi-badge-color-warning {
    background-color: rgba(255, 184, 0, 0.2) !important;
    color: #7a5200 !important;
}

.fi-badge-color-danger {
    background-color: var(--tocumen-danger-soft) !important;
    color: var(--tocumen-danger) !important;
}

.dark .fi-body {
    background-color: #07101d;
}

.dark .fi-sidebar,
.dark .fi-section {
    background-color: #07101d !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
}

.dark .fi-sidebar-item-button[aria-current='page'],
.dark .fi-sidebar-item-button.fi-active,
.dark [data-active='true'] .fi-sidebar-item-button {
    color: var(--tocumen-white) !important;
    background-color: rgba(255, 255, 255, 0.08) !important;
}
```

## Paso 3: Compilar el tema Filament

Compila el tema de Filament con Tailwind 3 CLI:

```bash
npx tailwindcss@3 --input ./resources/css/filament/admin/theme.css --output ./public/css/filament/admin/theme.css --config ./resources/css/filament/admin/tailwind.config.js --minify
```

Este comando no cambia `package.json`; usa Tailwind 3 temporalmente via `npx`.

## Paso 4: Ajustar `AdminPanelProvider.php`

Edita `app/Providers/Filament/AdminPanelProvider.php`.

Agrega estas importaciones:

```php
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
```

`Color` ya existe en el provider actual pero se necesita para `->colors()`. Las tres restantes son nuevas.

Opcionalmente puedes ordenar las importaciones existentes para dejar `Filament\Support\Assets\Js` y `Filament\Support\Facades\FilamentAsset` solo si realmente se usan. Actualmente `FilamentAsset` no se usa dentro de este provider.

Dentro del encadenamiento de `$panel`, despues de `->login()` agrega:

```php
->brandName('Taxi Tocumen')
->brandLogo(new HtmlString('
    <div class="tocumen-panel-brand">
        <span class="tocumen-panel-brand__mark">T</span>
        <span class="tocumen-panel-brand__copy">
            <span class="tocumen-panel-brand__eyebrow">Reserva de taxis</span>
            <span class="tocumen-panel-brand__name">Taxi Tocumen</span>
        </span>
    </div>
'))
->brandLogoHeight('2.5rem')
->renderHook(
    PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
    fn (): string => Blade::render('
        <style>
            .fi-simple-layout {
                background-image:
                    linear-gradient(rgba(16, 37, 66, 0.58), rgba(0, 15, 97, 0.72)),
                    url("/images/login-bg.jpg") !important;
                background-size: cover !important;
                background-position: center !important;
                background-repeat: no-repeat !important;
                background-attachment: fixed !important;
            }

            .fi-simple-layout main,
            .fi-simple-layout .bg-gray-50,
            .fi-simple-layout .dark\:bg-gray-950,
            .fi-simple-layout > div {
                background-color: transparent !important;
            }

            .fi-simple-main {
                background-color: rgba(255, 255, 255, 0.88) !important;
                backdrop-filter: blur(18px) !important;
                -webkit-backdrop-filter: blur(18px) !important;
                border: 1px solid rgba(255, 255, 255, 0.45) !important;
                border-radius: 1.25rem !important;
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.32) !important;
            }

            .dark .fi-simple-main {
                background-color: rgba(16, 37, 66, 0.86) !important;
                border-color: rgba(255, 255, 255, 0.14) !important;
            }

            .fi-simple-main label,
            .fi-simple-main .fi-fo-field-wrp-label {
                color: #102542 !important;
                font-weight: 700 !important;
            }

            .dark .fi-simple-main label,
            .dark .fi-simple-main .fi-fo-field-wrp-label {
                color: #ffffff !important;
            }
        </style>
    '),
)
->theme(asset('css/filament/admin/theme.css'))
```

Luego cambia los colores del panel para alinear estados con la marca. Filament 3 no acepta strings hexadecimales directos en `->colors()`; se debe usar `Color::hex()`:

```php
->colors([
    'primary' => Color::hex('#001689'),
    'info'    => Color::hex('#3b49bf'),
    'warning' => Color::hex('#ffb800'),
    'success' => Color::hex('#16a34a'),
    'danger'  => Color::hex('#c8102e'),
])
```

## Paso 5: Eliminar el duplicado de `html5-qrcode`

El script `html5-qrcode` esta registrado en dos lugares con versiones y CDNs distintos:

| Archivo | Version | CDN |
|---|---|---|
| `app/Providers/AppServiceProvider.php` | `2.3.8` | cdnjs.cloudflare.com |
| `app/Providers/Filament/AdminPanelProvider.php` | `2.3.10` | unpkg.com |

Esto causa que el script se cargue dos veces en el panel, con versiones distintas. Debes eliminar el registro de `AppServiceProvider.php`.

En `app/Providers/AppServiceProvider.php`, elimina estas lineas del metodo `boot()`:

```php
FilamentAsset::register([
    Js::make('html5-qrcode', 'https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js'),
]);
```

Y si `FilamentAsset` y `Js` ya no se usan en ese archivo, elimina tambien sus imports:

```php
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
```

El asset queda unicamente en `AdminPanelProvider.php` via `->assets([...])`, que es el lugar correcto porque el escaner QR vive dentro del panel Filament.

## Paso 6: Verificacion

### 6a. Preparar el directorio de salida

El directorio `public/css/filament/admin/` debe existir antes de compilar. Crealo si no existe:

```bash
# Linux / Mac
mkdir -p public/css/filament/admin

# Windows (PowerShell)
New-Item -ItemType Directory -Force -Path public\css\filament\admin
```

### 6b. Preparar la imagen de fondo del login

Descarga o copia una imagen institucional en `public/images/login-bg.jpg`. El CSS del `renderHook` apunta a `/images/login-bg.jpg`. Si prefieres usar una URL externa temporal, edita esa ruta antes de compilar, pero ten en cuenta que una URL externa puede dejar de funcionar y es una dependencia fuera de tu control.

### 6c. Compilar el tema Filament

```bash
npx tailwindcss@3 --input ./resources/css/filament/admin/theme.css --output ./public/css/filament/admin/theme.css --config ./resources/css/filament/admin/tailwind.config.js --minify
```

### 6d. Limpiar caches de Laravel

Cada vez que se modifica `AdminPanelProvider.php` o cualquier provider, limpia las cachés para evitar que Laravel sirva versiones compiladas del provider anterior:

```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```

### 6e. Ejecutar calidad de codigo

Si se toco `AdminPanelProvider.php` o `AppServiceProvider.php`:

```bash
vendor/bin/pint --dirty
php artisan test --compact
```

Si solo se cambia documentacion, no hace falta ejecutar Pint ni tests.

### 6f. Revision visual

Abre `/admin` y revisa:

- Login con fondo institucional.
- Tarjeta de login legible en modo claro y oscuro.
- Sidebar con marca y estado activo visible.
- Topbar oscuro con iconos legibles.
- Tablas, filtros y acciones de `Reservas`.
- Badges de estados: pendiente, confirmado, escaneada y cancelada.

## Riesgos y cuidados

- Las clases internas `.fi-*` son parte del HTML generado por Filament. Pueden cambiar en upgrades mayores.
- Evita usar demasiado `!important` fuera del CSS del tema Filament.
- No uses `@tailwind base`, `@tailwind components`, `@tailwind utilities` en el tema Filament de este proyecto.
- No mezcles el tema Filament con `resources/css/app.css`.
- No cambies dependencias sin aprobacion previa.
- Si se actualiza Filament a v4 en el futuro, se debe revisar esta estrategia porque Filament v4 ya esta alineado con Tailwind 4.
- No uses strings hexadecimales directos en `->colors()`; siempre usa `Color::hex()`. Pasar strings crudos causa un error en tiempo de ejecucion en Filament 3.
- No uses URLs externas para la imagen de fondo del login en produccion. Aloja la imagen en `public/images/` para evitar dependencias externas que pueden cambiar o caer.
- Decide si `public/css/filament/admin/theme.css` se commitea al repositorio o se genera en cada deploy. Si se genera en deploy, agrega el paso de compilacion al pipeline de CI y considera agregar el archivo a `.gitignore`:

```
# .gitignore
public/css/filament/admin/theme.css
```

Si se commitea, cada cambio al tema requiere re-compilar y commitear el CSS resultante.

## Prompt maestro actualizado

Implementa una mejora visual en el panel Filament de este proyecto Laravel 12 siguiendo este protocolo de ejecucion controlada.

---

### Protocolo de ejecucion obligatorio

Antes de ejecutar cualquier paso debes leer y aplicar estas reglas sin excepcion.

#### Archivos de control

Usa dos archivos para registrar el estado de la ejecucion:

- `docs/logs/copia-visual-progress.md` — log de pasos ejecutados.
- `docs/logs/copia-visual-errors.md` — registro de errores encontrados y sus soluciones.

Si `docs/logs/` no existe, crealo antes de comenzar.

#### Antes de iniciar

1. Lee `docs/logs/copia-visual-progress.md` si existe.
2. Identifica el ultimo paso completado con exito.
3. Retoma desde el siguiente paso pendiente. No re-ejecutes pasos ya completados.
4. Si el log no existe, comienza desde el Paso 1.

#### Al completar cada paso

Agrega una entrada al log con este formato:

```
[PASO N] [FECHA HORA] COMPLETADO
Descripcion: <que se hizo>
Resultado: <output relevante o "sin output">
```

#### Al encontrar un error

Antes de intentar resolver un error, haz lo siguiente:

1. Lee `docs/logs/copia-visual-errors.md` completo.
2. Busca si ya existe una entrada con el mismo mensaje de error o un error similar.
3. **Si el error ya fue registrado:** aplica directamente la solucion documentada. No intentes una solucion diferente ni repitas diagnostico. Registra en el progress log que se aplico una solucion previa.
4. **Si el error es nuevo:** intenta resolverlo, y al resolverlo agrega una entrada en `docs/logs/copia-visual-errors.md` con este formato:

```
## ERROR [N] — [FECHA HORA]

**Paso:** <numero y nombre del paso>
**Comando o archivo:** <donde ocurrio>
**Mensaje de error:**
<texto exacto del error>

**Causa identificada:** <explicacion breve>

**Solucion aplicada:**
<pasos exactos que resolvieron el error>

**Estado:** RESUELTO
```

5. Si no puedes resolver el error despues de un intento, registralo con `Estado: PENDIENTE` y detente. Informa al usuario antes de continuar.

#### Regla de oro

No pases al siguiente paso hasta que el paso actual este confirmado como exitoso y registrado en el log.

---

### Condiciones del proyecto

- Filament 3.3.
- Tailwind CSS 4 para la app principal.
- El tema de Filament debe compilarse aparte con Tailwind 3 CLI.
- No agregues el tema Filament al `input` de Vite.
- Usa `->theme(asset('css/filament/admin/theme.css'))`.
- Usa `Color::hex()` en `->colors()`, nunca strings hexadecimales directos.
- Usa la identidad visual Tocumen documentada en `docs/STYLE_GUIDE_TOCUMEN.md`.
- Mantén intacta la funcionalidad de recursos, reservas, QR y correos.

---

### Pasos de implementacion

**Paso 1 — Crear archivos de control**
Crea `docs/logs/copia-visual-progress.md` y `docs/logs/copia-visual-errors.md` si no existen. Registra inicio en el progress log.

**Paso 2 — Crear el tema Filament**
Ejecuta `php artisan make:filament-theme admin --no-interaction`. Verifica que se crearon `resources/css/filament/admin/theme.css` y `resources/css/filament/admin/tailwind.config.js`.

**Paso 3 — Editar el CSS del tema**
Reemplaza el contenido de `resources/css/filament/admin/theme.css` con el CSS completo definido en la seccion "Paso 2" de este documento. Verifica que el archivo inicie con `@import '../../../../vendor/filament/filament/resources/css/theme.css';`.

**Paso 4 — Preparar imagen de fondo**
Verifica que existe `public/images/login-bg.jpg`. Si no existe, informa al usuario y espera confirmacion antes de continuar. No uses URLs externas.

**Paso 5 — Crear directorio de salida**
Verifica o crea `public/css/filament/admin/`. En Windows PowerShell: `New-Item -ItemType Directory -Force -Path public\css\filament\admin`. En Linux/Mac: `mkdir -p public/css/filament/admin`.

**Paso 6 — Compilar el tema Filament**
Ejecuta:
```bash
npx tailwindcss@3 --input ./resources/css/filament/admin/theme.css --output ./public/css/filament/admin/theme.css --config ./resources/css/filament/admin/tailwind.config.js --minify
```
Verifica que `public/css/filament/admin/theme.css` fue creado y tiene contenido.

**Paso 7 — Modificar `AdminPanelProvider.php`**
Agrega los imports, `->brandName()`, `->brandLogo()`, `->brandLogoHeight()`, `->renderHook()`, `->theme()` y `->colors()` segun la seccion "Paso 4" de este documento. Usa `Color::hex()` en `->colors()`.

**Paso 8 — Eliminar duplicado de QR en `AppServiceProvider.php`**
Elimina el bloque `FilamentAsset::register([...])` y sus imports `Js` y `FilamentAsset` si ya no se usan en ese archivo. Verifica que `AdminPanelProvider.php` conserva su `->assets([...])` con `html5-qrcode`.

**Paso 9 — Limpiar caches**
Ejecuta en orden:
```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```
Verifica que cada comando retorna `INFO` sin errores.

**Paso 10 — Calidad de codigo**
Ejecuta `vendor/bin/pint --dirty`. Si modifica archivos, registra cuales. Luego ejecuta `php artisan test --compact`. Si algun test falla, registra el error segun el protocolo antes de continuar.

**Paso 11 — Verificacion visual**
Abre `/admin` en el navegador y verifica: login con fondo institucional, tarjeta glassmorphism, sidebar con marca Tocumen, topbar oscuro, paleta de colores correcta en tablas y badges. Registra el resultado en el progress log.
