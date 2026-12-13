# Gestión Demo: sistema de ventas y cuentas corrientes

![Tests](https://github.com/GabrielScacovsky/gestion-demo/actions/workflows/tests.yml/badge.svg)

**English summary:** a Laravel 13 / PHP 8.3 / MySQL web app to manage sales, purchases, customer and supplier credit accounts, checks and PDF sales receipts for a small workshop that sells materials by the square meter. It was migrated step by step from Laravel 5.8 / PHP 7.4, guarded by an automated test suite (53 tests) and CI. All data in this repository is fake (generated with Faker).

Aplicación web para un taller que vende materiales por medida. Reemplaza planillas y cálculos a mano: precios, clientes, cuentas corrientes, cheques y boletas en PDF.

> **Todos los datos son inventados.** Los clientes, proveedores, precios y movimientos salen de seeders con Faker (`es_AR`). No hay datos ni marcas de ninguna empresa real.

## Qué hace

- **Clientes y proveedores:** datos de contacto, condición de IVA, descuentos y observaciones.
- **Catálogo de insumos:** materiales con costo y tres listas de precio, en pesos o dólares (con cotización configurable).
- **Presupuestos, proformas y boletas de venta:** cada renglón se carga con largo, alto y espesor; el sistema calcula los m², aplica el precio de lista y el descuento, suma el IVA y descuenta adelantos.
- **Boletas de compra a proveedores.**
- **Cuentas corrientes** de clientes y proveedores, con deuda, pagos y saldo, y descarga en PDF.
- **Cheques:** banco, número, importe y fechas de entrada, vencimiento y salida.
- **PDF de boletas** generados sobre una plantilla (FPDF + FPDI) y de cuentas corrientes (DomPDF).
- **Dos niveles de usuario:** el administrador ve los costos y el operador no.
- **Acceso seguro:** claves con bcrypt (las cuentas viejas con SHA1 se actualizan solas en el primer ingreso), sesión nueva al entrar, límite de 5 intentos por minuto, formulario con token CSRF y todas las rutas protegidas por un middleware, incluidas las altas, cambios y bajas.

## Capturas

| Ingreso | Clientes |
|---|---|
| ![Ingreso](docs/capturas/login.png) | ![Clientes](docs/capturas/clientes.png) |

| Boleta de venta | Boleta en PDF |
|---|---|
| ![Boleta de venta](docs/capturas/boleta.png) | ![Boleta en PDF](docs/capturas/boleta-pdf.png) |

| Cheques |
|---|
| ![Cheques](docs/capturas/cheques.png) |

## Tecnología

PHP 8.3, Laravel 13, MySQL, Blade, Semantic UI, jQuery, DataTables, FPDF/FPDI y barryvdh/laravel-dompdf. Pruebas con PHPUnit 12 e integración continua con GitHub Actions.

## Instalación

Requiere PHP 8.3, Composer y MySQL (se probó con PHP 8.3). También se puede usar [Laragon](https://laragon.org) en Windows o Docker (ver abajo).

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Creá una base de datos vacía y completá `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`. Después:

```bash
php artisan migrate --seed
php artisan serve
```

Abrí `http://127.0.0.1:8000/login`.

### Con Docker

```bash
docker compose up -d
docker compose exec app composer install
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

La aplicación queda en `http://127.0.0.1:8000`. La base MySQL del compose es solo para desarrollo.

## Usuarios de demostración

| Usuario | Clave | Rol |
|---|---|---|
| `admin` | `admin123` | Administrador (ve costos) |
| `operador` | `operador123` | Operador |

Son claves de prueba. No las uses en un sistema real.

## Datos de ejemplo

`php artisan migrate:fresh --seed` carga: 10 proveedores, unos 35 insumos, 40 clientes, 15 presupuestos, 30 boletas de venta y 12 proformas con sus cuentas corrientes, 15 boletas de compra y 25 cheques. Los seeders usan una semilla fija, así que siempre generan datos equivalentes. La plantilla de las boletas en PDF está en `public/pdf/PlantillaBoleta.pdf`.

## Pruebas automáticas

La suite tiene 53 pruebas: acceso y permisos, clientes, cuentas corrientes (incluido el PDF), emisión y anulación de boletas de venta, y el recorrido por todas las pantallas como administrador y como operador.

```bash
vendor/bin/phpunit                          # SQLite en memoria (rápido)
vendor/bin/phpunit -c phpunit.mysql.xml     # MySQL: corre todo
```

Algunas pruebas necesitan MySQL, porque el sistema usa consultas propias de ese motor, y se omiten con SQLite. Para correr la versión MySQL, creá una base vacía llamada `gestion_test`. **Cuidado:** esas pruebas borran y recrean las tablas de esa base, así que no uses la de tus datos. El workflow de GitHub Actions corre las dos versiones en cada cambio.

## Migración de Laravel 5.8 a 13

El proyecto empezó en Laravel 5.8 y PHP 7.4. Se actualizó de a un salto (6, 7, 8, 9, 10, 11, 12 y 13), corriendo las pruebas y guardando un commit y una etiqueta de git en cada paso. El detalle del plan, las dependencias reemplazadas y los riesgos está en [`docs/MIGRACION.md`](docs/MIGRACION.md).

## Estructura

```
app/Http/Controllers   Un controlador por módulo (clientes, boletas, cheques, etc.)
app/Autenticacion      Verificación de claves (bcrypt, con migración desde SHA1)
app/Http/Middleware    RequiereLogin: exige sesión iniciada en todas las rutas
app/Libraries/pdf.php  Generación de las boletas y presupuestos en PDF
database/migrations    Esquema (la última migración completa tablas y columnas faltantes)
database/seeders       Datos de demostración con Faker
resources/views        Vistas Blade por módulo
tests                  Pruebas automáticas (PHPUnit)
```

## Mejoras pendientes

- Pasar el login a los guards y usuarios nativos de Laravel, o sumar roles y permisos.
- Agregar una API REST (por ejemplo con Laravel Sanctum) y su documentación.
- Reemplazar las librerías FPDF/FPDI copiadas en `app/Libraries` por paquetes de Composer.
- Reescribir las consultas exclusivas de MySQL para que todas las pruebas corran también con SQLite.
- Eliminar código sin uso (por ejemplo, la consulta a un modelo `Presupuesto` que ya no existe en `InsumosController`, y los controladores de autenticación de fábrica).
