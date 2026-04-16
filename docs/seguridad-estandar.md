# Estándares de Seguridad y Cumplimiento (Backend Laravel)

Este documento define la estructura de seguridad obligatoria para todos los módulos del sistema. El incumplimiento de estos estándares se considera un riesgo crítico.

## 1. Seguridad de API (Intervención Externa)

### 1.1 Autenticación y Autorización
- **Sanctum/Passport:** Uso obligatorio de tokens con expiración.
- **JWT Hardening:** Las llaves privadas no deben estar en el código; deben rotarse periódicamente.
- **Principio de Menor Privilegio:** Cada endpoint debe tener una `Policy` asociada. No se permiten accesos "abiertos" por defecto.

### 1.2 Protección de Transporte
- **SSL/TLS Obligatorio:** Todo tráfico debe ser HTTPS.
- **HSTS:** Implementar Strict-Transport-Security para prevenir ataques de degradación.

### 1.3 Control de Abusos
- **Rate Limiting:**
    - General: 60 r/m por IP.
    - Auth (Login/Register): 5 r/m por IP/Email.
    - API Pesada (Reportes): 10 r/m por usuario.

## 2. Seguridad de Software (Integridad de Datos)

### 2.1 Prevención de Inyecciones
- **SQL Injection:** Uso exclusivo de Query Builder o Eloquent. Prohibido el uso de `DB::raw()` con entrada directa del usuario.
- **XSS (Cross-Site Scripting):** Sanitización en el Middleware antes de procesar el `FormRequest`. Escapado automático en Blade (usar `{{ }}` y evitar `{!! !!}`).

### 2.2 Trazabilidad y Auditoría
- **Audit Trails:** Todo cambio en modelos de "Core" (Dinero, Roles, Usuarios, Documentos) debe registrar el `user_id`, `ip_address`, `valores_anteriores` y `valores_nuevos`.
- **Error Handling:** Nunca mostrar stack traces o errores de DB en producción (usar logs centralizados).

### 2.3 Protección de Datos Sensibles (PII)
- **Column Encryption:** Encriptar campos como DNI, Teléfonos y Direcciones en la DB.
- **Masking:** En las respuestas de la API, enmascarar datos parciales (ej: `****-****-1234`).

## 3. Seguridad de Infraestructura y Despliegue

### 3.1 Gestión de Secretos
- **Cero Secretos en Git:** Las llaves de API, contraseñas de DB y secretos de App deben vivir únicamente en variables de entorno o gestores de secretos (AWS Secrets Manager / Vault).

### 3.2 Sesiones y Cookies
- **Secure Flags:** `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`.
- **Stateless Prep:** Preferir `token` sobre `cookie` para aplicaciones desacopladas.

## 4. Checklist de Desarrollo Seguro (Do's & Don'ts)

| Situación | Práctica Segura | Práctica Insegura |
| :--- | :--- | :--- |
| **Búsqueda** | Usar Scopes de Eloquent con bindings. | Concatenar variables en `->whereRaw("...")`. |
| **Archivos** | Validar MIME type y guardar en S3 con path aleatorio. | Guardar en `/public` con el nombre original. |
| **Emails** | Usar plantillas con datos escapados. | Enviar HTML crudo generado por concatenación. |
| **Passwords** | Siempre `Hash::make()` (Bcrypt/Argon2). | Guardar en texto plano o MD5. |

---
> [!IMPORTANT]
> Esta estructura debe ser revisada por el líder técnico antes de cada paso a producción.
