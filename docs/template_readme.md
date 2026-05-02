# [Project Name] - Premium Laravel Template

Built with the **Antigravity Premium Architecture** standard.

## 🚀 Core Stack
- **Framework:** Laravel 12
- **Admin Panel:** Filament 5, Blueprint 2.13, Pest 3
- **Testing:** Pest PHP
- **Frontend:** Tailwind CSS + Vite

## 🛠 Architectural Layers
This project follows a strict layered architecture to ensure scalability and AI compatibility.

### 1. Business Logic
- **`app/Actions`**: Discrete, single-purpose business use cases.
- **`app/Services`**: Complex operational coordination.
- **`app/Enums`**: Typed states and types (no magic strings).

### 2. Reactivity & Authorization
- **`app/Observers`**: Automatic field updates and sync logic.
- **`app/Policies`**: Centralized permission management.
- **`app/Events` / `app/Listeners`**: Decoupled asynchronous behavior.

### 3. Interface Separation
- **`app/Http/Controllers/Web`**: Public/Web views.
- **`app/Http/Controllers/Api/V1`**: Versioned API endpoints.
- **`app/Http/Requests`**: Dedicated validation for every input.
- **`app/Http/Resources`**: Transformation layers for JSON responses.

## 📦 Filament Standards
Resources are modularized:
- `app/Filament/Resources/[Model]/Schemas/`
- `app/Filament/Resources/[Model]/Tables/`

## 🧪 Testing
Run tests with:
```bash
php artisan test --parallel
# or
./vendor/bin/pest
```

## 📜 Regulatory Rules
See `.clinerules` for the mandatory patterns that all contributors (including AI agents) must follow.
