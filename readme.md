# Gestión Demo: sistema de ventas y cuentas corrientes

**English summary:** a Laravel 5.8 / PHP / MySQL web app to manage sales, purchases, customer and supplier credit accounts, checks and PDF sales receipts for a small workshop that sells materials by the square meter. All data in this repository is fake (generated with Faker).

Aplicación web para un taller que vende materiales por medida. Reemplaza planillas y cálculos a mano: precios, clientes, cuentas corrientes, cheques y boletas en PDF.

## Capturas

![Login](docs/capturas/login.png)
![Clientes](docs/capturas/clientes.png)
![Boleta de venta](docs/capturas/boleta.png)
![Boleta en PDF](docs/capturas/boleta-pdf.png)
![Cheques](docs/capturas/cheques.png)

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

## Tecnología

PHP, Laravel 5.8, MySQL, Blade, Semantic UI, jQuery, DataTables, FPDF/FPDI y barryvdh/laravel-dompdf.

## Instalación

Requiere PHP 7.1 a 7.4 (por la versión de Laravel), Composer y MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Creá una base de datos vacía y completá `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`. Después:

```bash
composer dump-autoload
php artisan migrate --seed
php artisan serve
```

Abrí `http://127.0.0.1:8000/login`.

## Usuarios de demostración

| Usuario | Clave | Rol |
|---|---|---|
| `admin` | `admin123` | Administrador (ve costos) |
| `operador` | `operador123` | Operador |

Son claves de prueba. No las uses en un sistema real.

## Datos de ejemplo

`php artisan migrate:fresh --seed` carga: 10 proveedores, unos 35 insumos, 40 clientes, 15 presupuestos, 30 boletas de venta y 12 proformas con sus cuentas corrientes, 15 boletas de compra y 25 cheques. Los seeders usan una semilla fija, así que siempre generan datos equivalentes. La plantilla de las boletas en PDF está en `public/pdf/PlantillaBoleta.pdf`.

## Estructura

```
app/Http/Controllers   Un controlador por módulo (clientes, boletas, cheques, etc.)
app/Autenticacion      Verificación de claves (bcrypt, con migración desde SHA1)
app/Http/Middleware    RequiereLogin: exige sesión iniciada en todas las rutas
app/Libraries/pdf.php  Generación de las boletas y presupuestos en PDF
database/migrations    Esquema (la última migración completa tablas y columnas faltantes)
database/seeds         Datos de demostración con Faker
resources/views        Vistas Blade por módulo
```

## Mejoras pendientes

- Pasar el login a los guards y usuarios nativos de Laravel, o sumar roles y permisos.
- Agregar tests automáticos (hoy solo están los de ejemplo de Laravel) y una API REST.
- Actualizar Laravel y PHP a una versión con soporte.
- Eliminar código sin uso (por ejemplo, la consulta a un modelo `Presupuesto` que ya no existe en `InsumosController`).
