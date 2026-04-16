# Checklist de Salida a Producción (Go-Live)

Sigue estos puntos antes de habilitar el tráfico real hacia la aplicación para asegurar rendimiento y seguridad.

## 1. Configuración de Entorno (`.env`)
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_KEY` generado y seguro.
- [ ] `DEBUGBAR_ENABLED=false` (si está instalado).

## 2. Optimización de Laravel
- [ ] Ejecutar `php artisan optimize` (Caché de rutas y configuración).
- [ ] Ejecutar `php artisan view:cache`.
- [ ] Ejecutar `php artisan event:cache`.

## 3. Seguridad y Base de Datos
- [ ] `SESSION_SECURE_COOKIE=true` habilitado.
- [ ] Migraciones ejecutadas con `--force`.
- [ ] Backups de base de datos configurados y probados.
- [ ] Certificado SSL (HTTPS) instalado y forzado.

## 4. Colas y Caché
- [ ] `QUEUE_CONNECTION` seteado a `redis` o `database` (nunca `sync`).
- [ ] Supervisor o proceso similar monitoreando `php artisan queue:work`.
- [ ] `CACHE_STORE` seteado a `redis` o `memcached`.

## 5. Frontend y Otros
- [ ] Build de producción generado: `npm run build`.
- [ ] Logs centralizados configurados (Papertrail, Sentry, etc.).
- [ ] Health Check (`/api/health`) verificado en el entorno final.

---
> [!IMPORTANT]
> Nunca lances a producción sin antes haber corrido la suite completa de tests: `php artisan test`.
