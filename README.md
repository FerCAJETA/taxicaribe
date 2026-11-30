# Taxicaribe — Plataforma de Reservas de Traslados, Tours y Actividades

Sistema web monolítico desarrollado en **PHP / Laravel** y **MySQL** para la gestión integral de reservas de traslados privados, tours, actividades turísticas, flotilla de vehículos, zonas tarifarias y validación de evidencias de pago, con notificaciones automáticas en tiempo real mediante **Telegram Bot API**.

---

## Stack Tecnológico

* **Backend:** PHP 8.2+, Laravel Framework
* **Base de Datos:** MySQL / MariaDB (`taxicaribe_db`)
* **Frontend y Recursos:** Blade, JavaScript, Vite
* **Integraciones:** Telegram Bot API (alertas automáticas de reservas)
* **CI/CD y Publicación Web:** GitHub Actions y Railway (HTTPS en producción)

---

## Instalación y Ejecución Local

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/FerCAJETA/taxicaribe.git](https://github.com/FerCAJETA/taxicaribe.git)
   cd taxicaribe
   ```

2. **Instalar dependencias de backend y frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Configurar variables de entorno:**
   Copia el archivo de ejemplo y configura tus credenciales locales de MySQL y Telegram:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Preparar almacenamiento y compilar recursos:**
   ```bash
   php artisan storage:link
   npm run build
   ```

5. **Importar base de datos y levantar el servidor:**
   Importa el respaldo `taxicaribe_db.sql` en tu gestor MySQL y ejecuta:
   ```bash
   php artisan serve
   ```

---

## Política, Cumplimiento y Seguridad

* **Protección de credenciales:** El archivo `.env` y las claves sensibles (`APP_KEY`, credenciales de base de datos y `TELEGRAM_BOT_TOKEN`) están excluidos del control de versiones mediante `.gitignore` y se inyectan como secretos cifrados en producción.
* **Control de cambios en repositorio:** La rama `main` cuenta con reglas de protección que exigen revisión mediante *Pull Request* y ejecución exitosa del flujo de integración continua antes de integrar cambios.
* **Tráfico cifrado y modo producción:** En entorno productivo se fuerza el protocolo **HTTPS** desde `AppServiceProvider.php` y se desactiva la depuración (`APP_DEBUG=false`).
* **Licencia:** Proyecto basado en el framework Laravel bajo licencia [MIT](https://opensource.org/licenses/MIT).

---

## Pipeline CI/CD y Publicación Web

Cada `push` o *Pull Request* hacia la rama `main` dispara automáticamente el flujo `.github/workflows/ci.yml` en **GitHub Actions**, el cual ejecuta:
1. Validación de `composer.json` e instalación de dependencias.
2. Revisión de sintaxis en archivos PHP (`php -l`).
3. Auditoría de vulnerabilidades conocidas (`composer audit`).
4. Compilación de recursos estáticos con Vite (`npm run build`).

Una vez superadas las validaciones, **Railway** construye y publica la aplicación en un dominio productivo con certificado SSL/TLS activo.

---

## Operación y Protocolo de Rollback

* **Monitoreo operativo:** Supervisión continua de registros de aplicación (*Logs*) y consumo de recursos (CPU y memoria RAM) desde el panel de Railway.
* **Reversión rápida (Rollback):** Ante cualquier fallo crítico posterior a una liberación, el servicio se restablece en menos de un minuto mediante la opción **Rollback** hacia el último despliegue estable en Railway, o revirtiendo el *commit* en Git:
  ```bash
  git revert HEAD
  git push origin main
  ```

---

## Control de Versiones

Estado: Entorno de producción activo con integración continua.
El historial detallado de lanzamientos y mejoras se documenta bajo el estándar **SemVer** en el archivo [`CHANGELOG.md`](./CHANGELOG.md).
