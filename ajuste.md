# Prompt 
Contexto: Actúa como un Ingeniero de Software Senior especializado en el ecosistema Laravel. Tu objetivo es aplicar el plan de refactorización detallado en ajuste.md al repositorio actual.

Protocolo de Logging (Obligatorio): Antes de cada cambio, consulta y actualiza el archivo docs/logs/refactor_progress.log (crealo si no existe) siguiendo este formato:

markdown
## [Paso X] - [Nombre del Paso]
- **Estado Inicial:** [Descripción técnica breve]
- **Error Detectado:** [Si aplica, describe el error]
- **Verificación:** [Consulta logs anteriores para asegurar que este error no ha sido resuelto ya]
- **Acción:** [Cambio aplicado]
- **Validación:** [Resultado de la prueba post-cambio]
- **Resolución:** [Hecho/Pendiente]
Instrucciones de Ejecución:

Análisis de ajuste.md: Lee el archivo completo para entender las dependencias entre los 13 pasos.
Ejecución Secuencial: No saltes pasos. Cada paso depende de la estabilidad del anterior.
Deduplicación de Errores: Antes de aplicar una solución a un error, busca en el log si ese patrón de error ya fue registrado. Si ya existe una entrada con una solución exitosa para ese archivo/línea, omite el cambio o ajusta según el estado actual para evitar bucles infinitos de tokens.
Compresión de Contexto (Checkpoint): Tras completar y validar cada paso, genera un breve "Resumen de Estado Técnico" (máximo 3 líneas) y declara: "Contexto comprimido para Paso X. Listo para Paso Y". Esto te servirá para resetear tu enfoque mental en el siguiente objetivo.
Validación Técnica: Usa comandos php -l, Test-Path (PowerShell) o grep para confirmar que los cambios son correctos antes de darlos por terminados.
Reglas de Oro:

No asumas: Si un archivo mencionado en ajuste.md no existe o tiene rutas diferentes, detente y pregunta.
Precisión Quirúrgica: Solo modifica las líneas exactas mencionadas. Mantén la indentación y el estilo del código original.
Eficiencia de Tokens: No repitas el código completo de archivos grandes; usa bloques de diff o reemplazos precisos.
Primer Objetivo: Crea el directorio docs/logs y el archivo inicial refactor_progress.log, luego procede con el Paso 1 (Copiar stubs y blueprints) de ajuste.md.

# Ajuste de la Plantilla Laravel

Objetivo: convertir `laravel-template` en una plantilla generadora de proyectos Laravel institucionales. La plantilla debe crear un proyecto nuevo, instalar dependencias, copiar la arquitectura base, registrar proveedores/middlewares, validar que todo funciona y luego permitir eliminar la carpeta del template dejando solo el proyecto final listo para desarrollo.

---

## Orden de Implementacion

Seguir este orden exacto para evitar dependencias rotas entre pasos:

1. Corregir `$FoldersToCopy` — copiar stubs y blueprints
2. Corregir `Push-Location $Target` — dependencias en el lugar correcto
3. Unificar version de Filament en script y documentacion
4. Registrar `AdminPanelProvider` en el proyecto generado
5. Corregir `stubs/action.stub`
6. Corregir `HealthService`
7. Registrar `SecurityHeaders` en `bootstrap/app.php`
8. Agregar canal `audit` a `config/logging.php`
9. Registrar middlewares del portal ejecutivo (solo si `-WithPortal`)
10. Decidir destino del modulo `Category`
11. Agregar validacion final al instalador
12. Actualizar documentacion
13. Actualizar `.gitignore`

---

## Paso 1 — Copiar `stubs` y `blueprints`

**Archivo:** `setup-laravel-architecture.ps1` — linea 31

**Problema:** `stubs/` y `blueprints/` existen en el template pero no estan en `$FoldersToCopy`. El comando `php artisan make:architecture` falla en el proyecto generado porque no encuentra los stubs.

**Cambio:**

```powershell
# Antes (linea 31):
$FoldersToCopy = @("app", "bootstrap", "database", "docker", "docs", "resources", "routes", ".github", ".vscode")

# Despues:
$FoldersToCopy = @("app", "bootstrap", "database", "docker", "docs", "resources", "routes", "stubs", "blueprints", ".github", ".vscode")
```

**Validacion despues de generar un proyecto:**

```powershell
Test-Path ..\MiProyecto\stubs\action.stub      # debe ser True
Test-Path ..\MiProyecto\blueprints\sample-draft.yaml  # debe ser True
```

---

## Paso 2 — Ejecutar Composer y Artisan Dentro del Target

**Archivo:** `setup-laravel-architecture.ps1` — lineas 81-103

**Problema:** `composer install`, `composer require` y `php artisan key:generate` se ejecutan desde el directorio del template, no desde `$Target`. Las dependencias se instalan en el lugar equivocado.

**Cambio — reemplazar el bloque completo (lineas 81-103):**

```powershell
    if (-not $SkipDeps) {
        $runComposer = $true
        if ($Interactive) {
            $choice = Read-Host "Do you want to run 'composer install'? (Y/n)"
            if ($choice -eq "n") { $runComposer = $false }
        }

        if ($runComposer) {
            Push-Location $Target
            try {
                Write-Host "Running composer install... (this may take a while)" -ForegroundColor Yellow
                composer install --quiet

                if ($Fresh) {
                    Write-Host "Installing Filament, Blueprint and Pest..." -ForegroundColor Yellow
                    composer require "filament/filament:^3.2" --quiet
                    composer require --dev "laravel-shift/blueprint" --quiet
                    composer require --dev "pestphp/pest" "pestphp/pest-plugin-laravel" --quiet
                    php artisan pest:install --quiet
                }

                php artisan key:generate --quiet
                Write-Host "[OK] Composer dependencies installed and key generated" -ForegroundColor Green
            } finally {
                Pop-Location
            }
        }
    }
```

**Validacion:**

```powershell
cd ..\MiProyecto
composer show filament/filament    # debe mostrar ^3.2
php artisan --version              # debe arrancar sin errores
```

---

## Paso 3 — Unificar Version de Filament

**Problema:** `composer.json` raiz declara `filament/filament:^5.0` pero el script instala `^3.2`. La documentacion dice `^5.0`. Hay que elegir una version y usarla en todos lados.

**Decision institucional recomendada:**

```
PHP:       ^8.3
Laravel:   el que crea composer create-project laravel/laravel (actualmente 11.x)
Filament:  ^3.2  (version estable mas probada con Laravel 11)
Blueprint: ^2.13
Pest:      ^3.x  (compatible con Laravel 11)
```

**Archivos a actualizar:**

### `composer.json` raiz — reemplazar bloque require:

```json
{
    "require": {
        "php": "^8.3",
        "filament/filament": "^3.2"
    },
    "require-dev": {
        "laravel-shift/blueprint": "^2.13",
        "pestphp/pest": "^3.0",
        "pestphp/pest-plugin-laravel": "^3.0"
    }
}
```

### `docs/template_readme.md` — actualizar linea de versiones:

```
# Reemplazar:
Laravel 12, Filament PHP 5

# Por:
Laravel 11, Filament 3.2, Blueprint 2.13, Pest 3
```

### `guia.txt` — verificar y corregir referencias a Laravel 12/13 cambiandolas a Laravel 11.

**Validacion tras generar proyecto:**

```powershell
cd ..\MiProyecto
composer show laravel/framework   # debe mostrar 11.x
composer show filament/filament   # debe mostrar 3.x
composer show pestphp/pest        # debe mostrar 3.x
```

---

## Paso 4 — Registrar AdminPanelProvider en el Proyecto Generado

**Problema:** `AdminPanelProvider` se copia al proyecto generado pero no queda registrado. Por eso `/admin` no existe al arrancar.

**Nota importante:** En Laravel 11+, los providers se registran en `bootstrap/providers.php` (este archivo lo crea automaticamente `composer create-project`, no el template). El script debe modificarlo DESPUES de copiar archivos.

**Cambio en `setup-laravel-architecture.ps1` — agregar despues del bloque `Push-Location`:**

```powershell
# Registrar AdminPanelProvider en bootstrap/providers.php del proyecto generado
$providersFile = Join-Path $Target "bootstrap\providers.php"
if (Test-Path $providersFile) {
    $content = Get-Content $providersFile -Raw
    $providerClass = "    App\Providers\Filament\AdminPanelProvider::class,"

    if ($content -notlike "*AdminPanelProvider*") {
        # Insertar antes del cierre del array
        $content = $content -replace "(\];)", "$providerClass`n`$1"
        Set-Content -Path $providersFile -Value $content
        Write-Host "[OK] AdminPanelProvider registrado en bootstrap/providers.php" -ForegroundColor Green
    } else {
        Write-Host "[SKIP] AdminPanelProvider ya estaba registrado" -ForegroundColor Gray
    }
}
```

**Resultado esperado en `bootstrap/providers.php` del proyecto generado:**

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
];
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan route:list --path=admin | Select-String "login"
# Debe aparecer la ruta filament.admin.auth.login
```

---

## Paso 5 — Corregir `stubs/action.stub`

**Archivo:** `stubs/action.stub`

**Problema actual:**
- Extiende `BaseAction` sin importarlo
- Declara `execute()` pero `BaseAction` ya lo define; la subclase debe implementar `handle()`
- Usa `$this->transactional()` que no existe en `BaseAction` (la transaccion la maneja internamente `BaseAction::execute()`)
- Usa `UseCaseResult::failed()` que no existe (el metodo real es `UseCaseResult::error()`)

**Contenido correcto:**

```php
<?php

namespace {{ namespace }};

use App\Actions\BaseAction;
use App\Support\UseCaseResult;

class {{ class }} extends BaseAction
{
    protected function handle(mixed ...$args): UseCaseResult
    {
        $data = $args[0] ?? [];

        // TODO: Implement business logic.

        return UseCaseResult::success(
            data: $data,
            message: 'Action executed successfully.'
        );
    }
}
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan make:architecture Cliente
php -l app\Actions\Cliente\CreateCliente.php
# Debe decir: No syntax errors detected
```

---

## Paso 6 — Corregir `HealthService`

**Archivo:** `app/Services/HealthService.php` — lineas 16-27

**Problema:** El status general esta hardcodeado como `'ok'` aunque la base de datos, cache o storage esten caidos.

**Cambio — reemplazar el metodo `check()`:**

```php
public function check(): array
{
    $services = [
        'database' => $this->checkDatabase(),
        'cache'    => $this->checkCache(),
        'storage'  => $this->checkStorage(),
    ];

    $isHealthy = collect($services)->every(fn ($s) => $s['status'] === 'up');

    return [
        'status'    => $isHealthy ? 'ok' : 'degraded',
        'timestamp' => now()->toIso8601String(),
        'services'  => $services,
    ];
}
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan tinker --execute="dump(app(\App\Services\HealthService::class)->check());"
# Debe mostrar status: "ok" si todo esta up, "degraded" si algo falla
```

---

## Paso 7 — Registrar SecurityHeaders en bootstrap/app.php

**Archivo:** `bootstrap/app.php` — lineas 17-19

**Problema:** El middleware `SecurityHeaders` se copia al proyecto pero nunca se activa. Las peticiones HTTP no incluyen los headers de seguridad.

**Cambio — reemplazar el bloque `withMiddleware`:**

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
})
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan serve &
Start-Sleep 2
curl -I http://127.0.0.1:8000
# Debe mostrar: X-Frame-Options, X-Content-Type-Options, Content-Security-Policy
```

---

## Paso 8 — Agregar Canal `audit` a logging.php

**Problema:** `HasAuditLog` llama a `Log::channel('audit')` pero ese canal no existe en `config/logging.php` del proyecto generado. Cualquier uso de `HasAuditLog` lanzara una excepcion en runtime.

**El template no tiene `config/` porque ese directorio lo genera Laravel.** La solucion es que el script lo inserte despues de generar el proyecto.

**Cambio en `setup-laravel-architecture.ps1` — agregar despues del bloque de providers:**

```powershell
# Agregar canal audit a config/logging.php del proyecto generado
$loggingConfig = Join-Path $Target "config\logging.php"
if (Test-Path $loggingConfig) {
    $content = Get-Content $loggingConfig -Raw
    if ($content -notlike "*'audit'*") {
        $auditChannel = @"

        'audit' => [
            'driver' => 'single',
            'path' => storage_path('logs/audit.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
        ],
"@
        # Insertar antes del cierre del array 'channels'
        $content = $content -replace "('channels' => \[)", "`$1$auditChannel"
        Set-Content -Path $loggingConfig -Value $content
        Write-Host "[OK] Canal audit agregado a config/logging.php" -ForegroundColor Green
    } else {
        Write-Host "[SKIP] Canal audit ya existia" -ForegroundColor Gray
    }
}
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan config:show logging.channels.audit
# Debe mostrar la configuracion del canal
```

---

## Paso 9 — Registrar Middlewares del Portal Ejecutivo

**Condicion:** Solo cuando se ejecuta el script con `-WithPortal`.

**Problema:** Las rutas del portal usan aliases `executive.guest` y `executive.access`, pero no se registran en `bootstrap/app.php`.

**Cambio en `setup-laravel-architecture.ps1` — dentro del bloque `if ($WithPortal)`, despues de copiar archivos:**

```powershell
# Registrar aliases de middleware ejecutivo en bootstrap/app.php
$appFile = Join-Path $Target "bootstrap\app.php"
if (Test-Path $appFile) {
    $content = Get-Content $appFile -Raw
    if ($content -notlike "*executive.guest*") {
        $aliases = @"
    `$middleware->alias([
        'executive.guest'  => \App\Http\Middleware\EnsureExecutiveGuest::class,
        'executive.access' => \App\Http\Middleware\EnsureExecutiveAccess::class,
    ]);
"@
        # Insertar dentro de withMiddleware, antes del cierre
        $content = $content -replace "(->withMiddleware\(function \(Middleware \$middleware\) \{)", "`$1`n$aliases"
        Set-Content -Path $appFile -Value $content
        Write-Host "[OK] Middlewares ejecutivos registrados" -ForegroundColor Green
    }
}
```

**Validacion:**

```powershell
cd ..\MiProyecto
php artisan route:list --path=executive
# Las rutas deben aparecer sin errores de middleware no encontrado
```

---

## Paso 10 — Decidir el Destino del Modulo `Category`

**Situacion actual:**
- Existen: `app/Models/Category.php`, `app/Enums/CategoryStatus.php`, `app/Actions/Categories/CreateCategory.php`, `app/Services/CategoryService.php`
- **Falta:** migracion `create_categories_table`
- Si se corre `php artisan migrate` y luego `php artisan test --filter=CreateCategory`, los tests fallan por la tabla inexistente

**Opcion A — Demo funcional (agregar migracion):**

Crear `database/migrations/0001_01_01_000003_create_categories_table.php` en el template:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

**Opcion B — Ejemplo externo (recomendada para proyectos limpios):**

1. Crear carpeta `examples/category/` en el template
2. Mover ahi: `Category.php`, `CategoryStatus.php`, `CategoryService.php`, `CreateCategory.php` y su test
3. En `$FoldersToCopy` NO incluir `examples/`
4. Agregar flag opcional al script:

```powershell
[switch]$WithExampleCategory = $false

# Dentro del script, al final:
if ($WithExampleCategory) {
    $examplesPath = Join-Path $SourcePath "examples\category"
    # ... copiar archivos al proyecto generado
    Write-Host "[OK] Modulo Category de ejemplo copiado" -ForegroundColor Green
}
```

**Validacion si se elige Opcion A:**

```powershell
cd ..\MiProyecto
php artisan migrate
php artisan test --filter=CreateCategory
```

---

## Paso 11 — Agregar Validacion Final al Instalador

**Archivo:** `setup-laravel-architecture.ps1` — reemplazar las ultimas lineas

**Cambio — reemplazar el bloque final:**

```powershell
# ============================================================
# Validacion Final
# ============================================================
Write-Host "`n--- Validando proyecto generado ---" -ForegroundColor Cyan

Push-Location $Target
try {
    # Limpiar caches
    php artisan config:clear | Out-Null
    php artisan route:clear  | Out-Null

    # Verificar que las rutas cargan
    $routeCheck = php artisan route:list 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Routes OK" -ForegroundColor Green
    } else {
        Write-Host "[WARN] Routes check failed - review manually" -ForegroundColor Yellow
    }

    # Correr tests si no se omiten
    if (-not $SkipTests) {
        Write-Host "Running tests..." -ForegroundColor Yellow
        php artisan test
        if ($LASTEXITCODE -eq 0) {
            Write-Host "[OK] Tests OK" -ForegroundColor Green
        } else {
            Write-Host "[WARN] Some tests failed" -ForegroundColor Yellow
        }
    }
} finally {
    Pop-Location
}

Write-Host "`n--- Premium Architecture Setup Complete! ---" -ForegroundColor Blue
Write-Host "Project: $ProjectName" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:"
Write-Host "  cd $Target"
Write-Host "  php artisan migrate"
Write-Host "  php artisan serve"
Write-Host ""
Write-Host "Admin panel: http://127.0.0.1:8000/admin/login"
Write-Host "Health check: http://127.0.0.1:8000/api/health"
Write-Host ""
Write-Host "Once verified, you can delete the template:"
Write-Host "  cd .."
Write-Host "  Remove-Item .\laravel-template -Recurse"
```

**Agregar el parametro `$SkipTests` al bloque `param` (lineas 4-10):**

```powershell
param(
    [string]$Target     = ".",
    [switch]$Interactive = $true,
    [switch]$SkipDeps   = $false,
    [switch]$Fresh      = $false,
    [switch]$WithPortal = $false,
    [switch]$SkipTests  = $false
)
```

---

## Paso 12 — Actualizar Documentacion

### `guia.txt`

- Reemplazar `HasAuthor` por `HasAuditLog` en toda referencia al trait de auditoria
- Cambiar version Laravel 12/13 a Laravel 11
- Cambiar Filament ^5.0 a Filament ^3.2

### `README.md`

Documentar el flujo real de uso:

```powershell
# 1. Clonar el template
git clone <repo-template> laravel-template
cd laravel-template

# 2. Generar nuevo proyecto
powershell -File .\setup-laravel-architecture.ps1 -Target ..\MiProyecto -Fresh

# 3. Ingresar al proyecto generado
cd ..\MiProyecto

# 4. Configurar base de datos en .env y migrar
php artisan migrate

# 5. Correr tests
php artisan test

# 6. Levantar servidor
php artisan serve

# 7. (Opcional) Borrar el template una vez verificado
cd ..
Remove-Item .\laravel-template -Recurse
```

### `docs/template_readme.md`

- Actualizar stack: Laravel 11 / Filament 3.2 / Blueprint 2.13 / Pest 3
- Eliminar referencias a versiones no instaladas

---

## Paso 13 — Actualizar `.gitignore`

**Archivo:** `.gitignore` del template

Agregar al final para que proyectos generados dentro del template no aparezcan en git:

```gitignore
# Proyectos generados desde este template
CountCollector/
SistemaCamaras/
MiProyecto/
```

O de forma generica (mejor opcion): agregar una linea en el script que, si `$Target` esta dentro de `$SourcePath`, lo agregue automaticamente al `.gitignore` del template.

**Validacion:**

```powershell
cd laravel-template
git status --short
# No debe mostrar ?? con carpetas de proyectos generados
```

---

## Flujo Completo de Verificacion

Una vez aplicados todos los pasos, ejecutar:

```powershell
cd C:\xampp\htdocs\camaras\laravel-template
powershell -File .\setup-laravel-architecture.ps1 -Target ..\SistemaCamaras -Fresh
cd ..\SistemaCamaras
php artisan migrate
php artisan test
php artisan serve
```

### Checklist de resultado esperado

- [ ] `http://127.0.0.1:8000/` redirige al login
- [ ] `http://127.0.0.1:8000/admin/login` carga el panel Filament
- [ ] `http://127.0.0.1:8000/api/health` responde `{ "status": "ok" }`
- [ ] `php artisan make:architecture NombreModulo` genera archivos que compilan
- [ ] `php artisan test` pasa sin errores
- [ ] Los headers HTTP incluyen `X-Frame-Options` y `Content-Security-Policy`
- [ ] `storage/logs/audit.log` se crea al usar `HasAuditLog`
- [ ] El proyecto funciona sin que exista la carpeta `laravel-template`

---

## Resumen de Archivos Modificados

| Archivo | Cambio |
|---------|--------|
| `setup-laravel-architecture.ps1` | Agregar stubs/blueprints, Push-Location, registrar providers, audit channel, middlewares, validacion final, parametro SkipTests |
| `stubs/action.stub` | Corregir imports, cambiar execute() por handle(), eliminar transactional() y failed() |
| `app/Services/HealthService.php` | Calcular status real en lugar de hardcodear 'ok' |
| `bootstrap/app.php` | Registrar SecurityHeaders middleware |
| `composer.json` | Unificar a Filament ^3.2, Blueprint ^2.13, Pest ^3 |
| `docs/template_readme.md` | Actualizar versiones |
| `guia.txt` | Corregir HasAuthor -> HasAuditLog, versiones Laravel/Filament |
| `.gitignore` | Excluir proyectos generados |
