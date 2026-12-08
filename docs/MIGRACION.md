# Plan de migración: Laravel 5.8 → Laravel 13

Estado de partida: Laravel 5.8, PHP ^7.1.3, MySQL. Objetivo: Laravel 13 (PHP 8.3 o superior).

## Regla de oro
Un salto por vez, con los tests en verde antes de pasar al siguiente. Un commit (o rama) por salto.
`git tag pre-migracion` antes de empezar, así siempre se puede volver.

## Paso 0 — Red de seguridad (ya preparada)
- `vendor/bin/phpunit` en PHP 7.4 con la versión actual: todo debe pasar **antes** de tocar nada.
- Con MySQL (ver `docker-compose.yml` y el workflow de GitHub Actions) corren además 3 pruebas que se omiten en SQLite.
- Los tests describen el comportamiento actual: login/permisos, clientes, cuenta corriente, boletas de venta y PDF.
- Faltan por cubrir (agregar si hay tiempo): compras, cheques, presupuestos, proformas, contra-cuenta de compra.

## Paso 1 — Dependencias a revisar
| Paquete | Situación | Acción |
|---|---|---|
| laravel/framework 5.8.* | Sin soporte | Subir por etapas |
| barryvdh/laravel-dompdf ^0.9 | Antiguo | Subir a 2.x/3.x (cambia algo de config y de HTML/CSS) |
| fideloper/proxy | Abandonado | Reemplazar por el middleware `TrustProxies` propio del framework (L9+) |
| fzaninotto/faker | Abandonado | Reemplazar por `fakerphp/faker` |
| nunomaduro/collision ^3 | Antiguo | Subir con cada versión de Laravel |
| phpunit ^7.5 | Antiguo | PHPUnit 8 → 9 → 10/11 (sintaxis: `setUp(): void`, `@dataProvider` → atributos en 10+) |
| beyondcode/laravel-dump-server | Descontinuado desde L9 | Quitar |
| filp/whoops | Sustituido por Ignition/Collision | Quitar |
| app/Libraries (FPDF/FPDI) | Código copiado, sin gestor | Pasar a Composer (`setasign/fpdf`, `setasign/fpdi`) o reemplazar por DomPDF |
| `minimum-stability: dev` | Riesgoso | Pasar a `stable` |

## Paso 2 — Orden de saltos
1. **5.8 → 6 LTS** (PHP 7.2+). Cambios: helpers `str_*`/`array_*` salen del core (instalar `laravel/helpers` como puente), `Auth` scaffolding.
2. **6 → 7** (PHP 7.2.5+). Quitar `fideloper/proxy`. Sube Symfony 5.
3. **7 → 8** (PHP 7.3+). Factories basadas en clases, `database/seeds` → `database/seeders` con namespace; modelos a `app/Models` (opcional).
4. **8 → 9** (**PHP 8.0**). Aquí se pasa de PHP 7.4 a 8.x. Cambiar versión en Docker y CI. Estructura de `Kernel`/Flysystem 3.
5. **9 → 10** (PHP 8.1). Tipado en métodos del framework.
6. **10 → 11** (PHP 8.2). Estructura de aplicación simplificada: opcional adoptarla.
7. **11 → 12** (PHP 8.2+).
8. **12 → 13** (PHP 8.3+). Soporte vigente hasta 2028.

Para cada salto: leer la *Upgrade Guide* oficial de la versión de destino, correr `composer update`, arreglar, correr tests, commit.
Herramienta útil: **Laravel Shift** (de pago) o **Rector** (gratis) automatizan buena parte de los cambios mecánicos.

## Paso 3 — Riesgos conocidos de este proyecto
- **PHP 8 y parámetros de ruta:** en Laravel 5.8 con PHP 8 `update(Request $request)` falla ("Unknown named parameter"). Por eso hay que pasar a PHP 8 recién en el salto a Laravel 9, no antes.
- **SQL propio de MySQL** (no corre en SQLite): `SET @csum=0` en la cuenta corriente y `ORDER BY nombre` ambiguo en `/insumos`. Probar siempre con MySQL. Idealmente reescribir el saldo acumulado con una función de ventana o en PHP, y calificar `productos.nombre`.
- **Validación de claves** (`VerificadorDeClaves`): tiene tests unitarios; mantenerlos porque `password_hash` cambió defaults entre versiones.
- **PDF:** DomPDF cambia mucho entre 0.9 y 2.x. Revisar a ojo boletas, proformas y cuentas corrientes; el test solo verifica que el PDF se genere.
- **Sesión como autenticación** (`logueado`): funciona, pero conviene migrar a `Auth` + políticas cuando se haga la API.

## Paso 4 — Después de migrar
1. Pasar a modelos con `App\Models`, Form Requests y `$casts`.
2. Larastan (nivel 5) y Pint en CI.
3. API REST con Sanctum + API Resources + documentación OpenAPI.
4. README: descripción, capturas, cómo levantar con Docker, usuarios de demostración, cómo correr los tests.
5. Antes de publicar: confirmar permiso del cliente y revisar el historial de git en busca de datos reales/claves.

## Cómo probar la red de seguridad hoy
```bash
composer install
vendor/bin/phpunit            # usa SQLite en memoria
# con MySQL (corre todo):
docker compose up -d db
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3307 DB_DATABASE=gestion_test DB_USERNAME=root DB_PASSWORD=secret vendor/bin/phpunit
```
