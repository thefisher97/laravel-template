# laravel-template

Generador de proyectos Laravel institucionales con arquitectura premium, seguridad y motor generativo integrados.

**Stack:** PHP 8.3 / Laravel 12 / Filament 5 / Blueprint 2.13 / Pest 3

---

## Requisitos

- PHP 8.3+
- Composer
- Docker (opcional, recomendado para base de datos)

---

## Instalación

```powershell
# 1. Clonar el template
git clone https://github.com/thefisher97/laravel-template.git
cd laravel-template

# 2. Generar nuevo proyecto
powershell -NoProfile -File .\setup-laravel-architecture.ps1 -Target ..\MiProyecto -Fresh
powershell -NoProfile -File .\setup-laravel-architecture.ps1 -Target ..\camaraviewer -Fresh

# 3. Entrar al proyecto generado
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

### Flags del instalador

| Flag | Descripción |
|------|-------------|
| `-Target` | Directorio destino del proyecto generado |
| `-Fresh` | Crea proyecto Laravel limpio e instala dependencias |
| `-WithPortal` | Incluye el módulo Portal Ejecutivo |
| `-WithExampleCategory` | Copia el módulo Category de ejemplo |
| `-SkipDeps` | Omite `composer install` |
| `-SkipTests` | Omite la ejecución de tests al final |

---

## Definición del dominio (Blueprint)

Una vez generado el proyecto, el flujo recomendado para modelar la aplicación:

**Opción A — Modelado agéntico (recomendado)**

1. Describe tu negocio en `blueprints/esquema-descriptivo.md` en lenguaje natural.
2. Pídele a la IA: *"Usa el prompt maestro en `docs/modeling-master-prompt.md` para convertir mi descripción en un archivo `draft.yaml`"*.
3. Guarda el YAML generado en `blueprints/draft.yaml`.

**Opción B — Modelado manual**

1. Abre `blueprints/sample-draft.yaml` y adáptalo a tu necesidad.

Una vez tengas el YAML:

```bash
php artisan blueprint:build
```

---

## Generar un módulo

```bash
php artisan make:architecture NombreModulo
```

Genera en un segundo las tres capas del módulo: Action, Service y stub base.

Para usar la IA como asistente: *"Usa las reglas en `docs/ai-generator-rules.md` para crear el Action y el Service del módulo `NombreModulo`"*.

---

## Reglas de arquitectura

### Capas de lógica

| Capa | Ubicación | Responsabilidad |
|------|-----------|-----------------|
| Actions | `app/Actions/` | Una tarea, un archivo. Nombre: `VerbSustantivo` (ej. `CreateReport`) |
| Services | `app/Services/` | Lógica compleja o transversal. Nombre: `NounService` |
| Enums | `app/Enums/` | Obligatorios para estados y tipos. Cero strings mágicos |

### Filament organizado

Divide la configuración del Resource en subcarpetas:

```
app/Filament/Resources/NombreResource/
├── Schemas/    ← Formularios
└── Tables/     ← Tablas
```

### Modelos limpios

Los modelos solo contienen relaciones, scopes y casts. La lógica de negocio va en Actions o Services.

---

## Testing

```bash
# Crear un test
php artisan make:test NombreTest --pest

# Ejecutar todos los tests
php artisan test
```

Testea al menos los flujos principales de tus Actions.

---

## Verificación post-instalación

| Check | Resultado esperado |
|-------|--------------------|
| `http://127.0.0.1:8000/` | Redirige al login |
| `http://127.0.0.1:8000/admin/login` | Panel Filament carga |
| `http://127.0.0.1:8000/api/health` | `{ "status": "ok" }` |
| `php artisan make:architecture Test` | Genera archivos sin errores |
| `php artisan test` | Pasa sin errores |
| Headers HTTP | Incluyen `X-Frame-Options` y `Content-Security-Policy` |

---

## Seguridad y auditoría

- **Auditoría:** Los modelos usan el trait `HasAuditLog` — registra quién hizo qué en `storage/logs/audit.log`.
- **Seguridad HTTP:** Middleware `SecurityHeaders` activo globalmente desde `bootstrap/app.php`.
- **Errores:** Las excepciones devuelven JSON unificado con estructura `{ status, message, code }`.

---

## Documentación adicional

| Documento | Descripción |
|-----------|-------------|
| `docs/plantilla-arquitectura.md` | Convenciones completas de la arquitectura |
| `docs/ai-generator-rules.md` | Reglas para que la IA genere código compatible |
| `docs/modeling-master-prompt.md` | Prompt maestro para modelado de dominio |
| `docs/seguridad-estandar.md` | Estándar de seguridad de la plantilla |
| `blueprints/sample-draft.yaml` | Ejemplo de YAML para Blueprint |
| `examples/category/` | Módulo Category completo como referencia |
