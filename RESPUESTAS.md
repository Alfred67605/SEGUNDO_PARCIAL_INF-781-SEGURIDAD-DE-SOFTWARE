# RESPUESTAS.md — Parte F: Pregunta Teórica

## ¿Por qué `spatie/laravel-permission` cachea los permisos?

`spatie/laravel-permission` cachea los permisos en cada request porque consultar las tablas
`roles`, `permissions` y sus pivotes para **cada verificación** (`hasRole`, `hasPermissionTo`,
directivas Blade `@can`, middlewares) generaría decenas de consultas SQL por petición, degradando
el rendimiento. La caché almacena toda la estructura de roles y permisos en una entrada única
(normalmente en `cache` con clave `spatie.permission.cache`).

## ¿Qué problema de seguridad/consistencia surge si olvidas limpiar la caché tras un cambio?

Si un administrador **revoca o modifica permisos en producción** (por ejemplo, quita `gestionar roles`
al rol `supervisor`) pero **no llama** a `app()[PermissionRegistrar::class]->forgetCachedPermissions()`,
la caché antigua sigue vigente hasta que expire (por defecto 24 h). Durante ese intervalo el
supervisor **seguirá teniendo acceso** que ya fue revocado, constituyendo una **escalada de privilegios**
involuntaria y un fallo de consistencia en el sistema de autorización. El mismo riesgo aplica al
**otorgar** permisos: el usuario nuevo no los tendrá hasta que expire la caché.

**Solución:** llamar siempre a `forgetCachedPermissions()` después de cualquier operación CRUD
sobre roles o permisos (como se hace en `RoleController`), o configurar un TTL de caché corto.
