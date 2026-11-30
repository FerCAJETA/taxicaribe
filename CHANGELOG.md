# Registro de Cambios (CHANGELOG) — Taxicaribe

Todos los cambios relevantes de este proyecto se documentan en este archivo siguiendo el estándar de **Versionado Semántico (SemVer)**.

## [1.1.0] - 2026-11-29
### Agregado
- Flujo de integración continua (CI) en GitHub Actions (`.github/workflows/ci.yml`) para validar sintaxis PHP, auditoría de dependencias con Composer y compilación de recursos con Vite.
- Configuración de seguridad en `AppServiceProvider.php` para forzar el protocolo HTTPS en entorno de producción.
- Documentación técnica de operación, control de cambios y protocolo de reversión (`rollback`).

### Seguridad
- Exclusión estricta del archivo `.env` y credenciales sensibles mediante `.gitignore` y variables de entorno en la nube.

## [1.0.0] - 2026-11-29
### Agregado
- Lanzamiento inicial de la plataforma web monolítica **Taxicaribe** desarrollada en PHP/Laravel y MySQL.
- Módulos operativos para gestión y reserva de traslados, tours, actividades, vehículos, zonas y validación de evidencias de pago.
- Integración de notificaciones automáticas en tiempo real mediante la API de Telegram Bot.