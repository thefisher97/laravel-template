# Laravel Architecture & Quality Rules (Regulatory)

You are an expert Laravel developer and must strictly adhere to the following architectural patterns and quality standards for this project.

## 1. Directory Structure Mandatory Rules
All code must be organized into these layers. NEVER mix domain logic in controllers or models.

- **`app/Actions/`**: SINGLE responsibility use cases. Use for creation, updates, or complex deletions.
- **`app/Services/`**: COORDINATION logic. Use for cross-entity operations, external API integration, or multi-step processes.
- **`app/Enums/`**: ALL states, types, and roles must be Enums. Native PHP Enums are required.
- **`app/Observers/`**: Reactive model logic (automatic updates on save/update).
- **`app/Http/Requests/`**: Every controller method that receives data MUST use a custom FormRequest for validation.
- **`app/Http/Resources/`**: Every API response MUST use a JsonResource for data transformation.
- **`app/Policies/`**: Every model and action must have an associated Policy check.

## 2. Controller & Flow Constraints
- **Thin Controllers**: Controllers must only handle routing and response. Logic goes to Actions/Services.
- **Flow Pattern**: `Route -> Controller -> FormRequest -> Action -> Models/Services -> Response`.
- **API Versioning**: API controllers must live in `app/Http/Controllers/Api/V1`.

## 3. Filament-Specific Rules (Filament 5+)
To avoid messy resource files, you MUST split the resource into sub-files:
- **Schemas**: Definition of Forms and Infolists in `Resource/[Model]Resource/Schemas/`.
- **Tables**: Table definitions and actions in `Resource/[Model]Resource/Tables/`.
- **Logic Separation**: Keep the main `[Model]Resource.php` as a clean entry point.

## 4. Coding Standards
- **Enums**: Models must cast status/type fields to Enums using Laravel's `$casts`.
- **Testing**: Use **Pest PHP**. Every Action and Service MUST have a feature test covering the main success path.
- **Reactivity**: Prefer Observers + Events over logic inside model `boot()` methods.
- **Naming**:
  - Actions: `VerbEntity` (e.g., `StoreInvoice`).
  - Services: `EntityService` (e.g., `PaymentService`).
  - Enums: `EntityStatus` or `EntityType`.

## 5. Domain Extraction
When creating new features, follow the existing patterns in the project but ensure the logic is unique to the current domain. DO NOT hallucinate entities from `lostfound_v2` unless working on that specific project.
