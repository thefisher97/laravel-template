# Reglas de Generación para Asistentes de IA (Scaffolding Agent)

Si eres un Asistente de IA trabajando en este repositorio, debes seguir estas reglas estrictas para procesar esquemas de bases de datos y generar código:

## 1. Mapeo de Capas
Por cada entidad en el esquema, genera:
- **Migration:** Con índices en campos de búsqueda y auditoría básica.
- **Model:** Siempre debe usar el Trait `HasAuditLog`.
- **Policy:** Generar por defecto para Filament Shield.
- **Actions:** Un Action por cada operación destructiva o de creación (ej: `CreateTask`, `CompleteOrder`).
- **Services:** Si hay lógica que involucre más de un modelo (ej: `InvoicingService`).

## 2. Estándares de Código
- **Transaction First:** Todo `Action` debe heredar de `BaseAction` y usar el wrapper `$this->transactional()`.
- **Typed Returns:** Los métodos de Actions y Services deben retornar una instancia de `UseCaseResult`.
- **Enums Over Strings:** Si un campo tiene estados (status, type, role), crea un `Enum` en `app/Enums`.
- **Filament Resources:** No mezcles tabla y formulario. Separa en `Schemas/` y `Tables/` dentro del recurso.

## 3. Flujo de Generación Sugerido
1. Leer el `draft.yaml` en `/blueprints`.
2. Crear Migraciones y Modelos.
3. Crear Enums necesarios.
4. Generar el par Action/Service si el esquema define lógica compleja.
5. Crear el Recurso de Filament.
6. Generar un Feature Test que valide el camino feliz.

## 4. Prompt Maestro para Expansión
"Toma el siguiente esquema de base de datos y genera la arquitectura por capas completa (Models -> Actions -> Services -> Filament Resources) siguiendo estrictamente las reglas de `/docs/plantilla-arquitectura.md` y usando los stubs de `/stubs`."
