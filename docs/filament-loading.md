# Guía de UX: Estados de Carga y Skeletons

Para mantener una sensación de velocidad "Premium", esta plantilla incluye un sistema de Skeletons con animación Shimmer integrada.

## 1. Uso Básico (Blade)

Puedes usar el componente `<x-premium-skeleton />` en cualquier vista Blade o componente Livewire.

```blade
<!-- Línea de texto simple -->
<x-premium-skeleton type="text" />

<!-- Avatar + 3 líneas de texto -->
<div class="flex gap-4">
    <x-premium-skeleton type="circle" />
    <div class="flex-1">
        <x-premium-skeleton type="text" count="3" />
    </div>
</div>

<!-- Bloque o Tarjeta -->
<x-premium-skeleton type="card" width="full" height="64" />
```

## 2. Integración con Filament (Tables)

Para que las tablas de Filament muestren un skeleton mientras cargan los datos (especialmente útil en tablas grandes), sigue estos pasos:

### Habilitar Defer Loading
En tu Recurso de Filament (ej: `ProductResource.php`):

```php
public static function table(Table $table): Table
{
    return $table
        ->deferLoading() // <--- IMPORTANTE: Habilita la carga diferida
        ->columns([
            // ...
        ])
        ->emptyState(view('filament.tables.empty-skeleton')); // Opcional: Vista personalizada
}
```

### Animación Global
La animación `premium-shimmer` ya está inyectada globalmente en el `AdminPanelProvider`, por lo que puedes usarla en cualquier celda personalizada o vista de carga.

## 3. Mejores Prácticas
- **Consistencia:** Intenta que el skeleton tenga una forma similar al contenido final para evitar el "Layout Shift".
- **Sutileza:** El movimiento de brillo es suave por diseño para no distraer al usuario.
- **Transiciones:** Combina con `wire:loading` en Livewire para una transición fluida.
