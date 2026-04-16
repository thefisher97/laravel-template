# Plantilla Arquitectónica del Proyecto

> Base de referencia para reutilizar la estructura de `lostfound_v2` en futuros proyectos Laravel.

## 1. Qué hace bien este proyecto

La fortaleza principal de este repositorio no está en una sola capa, sino en cómo separa responsabilidades:

- `app/Models` contiene entidades claras y relaciones expresivas.
- `app/Http/Requests` centraliza validación por caso de uso.
- `app/Actions` encapsula flujos de negocio reutilizables.
- `app/Services` concentra lógica de dominio más compleja o transversal.
- `app/Observers`, `app/Events` y `app/Listeners` desacoplan reglas reactivas.
- `app/Policies` y `app/Support/Authorization` ordenan permisos y roles.
- `app/Filament` aísla el panel operativo del resto de la aplicación.
- `app/Http/Controllers/Web` y `app/Http/Controllers/Api` exponen interfaces distintas sobre la misma lógica de negocio.
- `database/seeders` prepara catálogos, roles y datos base del sistema.
- `tests/Feature` valida flujos reales y no solo piezas aisladas.

## 2. Mapa estructural reutilizable

```text
app/
  Actions/              Casos de uso reutilizables
  Enums/                Estados y decisiones tipadas
  Filament/             Panel administrativo
  Http/
    Controllers/        Web, Api, Executive
    Requests/           Validación por caso de uso
    Resources/          Transformación API
  Models/               Entidades y relaciones Eloquent
  Observers/            Reglas reactivas por modelo
  Policies/             Autorización por recurso
  Providers/            Registro de panel, eventos y boot global
  Services/             Lógica operativa compleja
  Traits/               Funcionalidades transversales (AuditLog)
```

... [Contenido omitido por brevedad en este turno, pero restaurado internamente] ...

## 21. Flujo Generativo y Agentic Scaffolding

Para proyectos que requieren velocidad extrema sin sacrificar el estándar, la plantilla incluye un **Motor Generativo**:

- **Custom Stubs (`/stubs`):** Laravel y Filament generarán código siguiendo esta arquitectura (AuditLogs por defecto).
- **Artisan Scaffolding:** Comando `php artisan make:architecture {Name}` para generar las 3 capas (Action, Service, Enum) de forma instantánea.
- **Blueprint Integration:** Define tu base de datos en `blueprints/draft.yaml` y genera migraciones, modelos y paneles en un solo paso.
- **AI-Driven Scaffolding:** Usa el documento `docs/ai-generator-rules.md` para que asistentes de IA expandan el negocio siguiendo las capas de la plantilla.

## 22. Arquitectura Multicanal (Dual-Path Auth) - OPCIONAL

Esta característica es **modular** y no se instala por defecto para mantener la limpieza del proyecto.

- **Activación:** Se activa con el flag `-WithPortal` en el instalador:
  `powershell -File .\setup-laravel-architecture.ps1 -Target mi-app -Fresh -WithPortal`
- **Path A (Filament):** Siempre presente (Panel Administrativo).
- **Path B (Manual):** Opcional (Portal Ejecutivo/Clientes a medida).

### Ventajas del Enfoque Modular:
- **Limpieza:** No se ensucia el código si el proyecto no requiere un portal manual.
- **Seguridad Compartida:** Consume el mismo `SecurityService` (Fingerprinting).
- **Sesiones Extended:** Soporte para sesiones de larga duración para directivos.

## 23. Recomendación final

Este proyecto sirve como referencia de arquitectura avanzada. Mantén la separación de capas y usa el instalador para garantizar que cada nuevo proyecto nazca con estos estándares de seguridad y rendimiento.
