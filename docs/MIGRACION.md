# Migración de Laravel 5.8 a Laravel 13

Este documento cuenta cómo se actualizó el proyecto, qué problemas aparecieron y cómo se resolvieron.

- **Punto de partida:** Laravel 5.8, PHP 7.4, MySQL, PHPUnit 7.5 y ningún test.
- **Punto de llegada:** Laravel 13, PHP 8.3, PHPUnit 12 y 53 tests automáticos con integración continua.
- **Método:** un salto de versión por vez. En cada salto: leer la guía oficial de actualización, cambiar `composer.json`, correr `composer update`, correr los tests, y guardar un commit con su etiqueta de git (`pre-migracion`, `laravel-6`, `laravel-7`, etc.).

## Paso 0: la red de seguridad

Antes de tocar nada se escribieron pruebas que describen cómo funciona el sistema **hoy**, para detectar cualquier cambio de comportamiento:

- Acceso: todas las pantallas exigen sesión, login correcto e incorrecto, límite de 5 intentos por minuto y migración de claves SHA1 a bcrypt.
- Las 11 pantallas principales abren como administrador y como operador.
- Clientes: alta, validación, modificación y baja.
- Cuentas corrientes: aportes, saldo y descarga del PDF.
- Boletas de venta: emitir una (numeración, una fila de ventas por unidad, deuda en la cuenta corriente) y anularla (se borra todo lo relacionado).

Las pruebas corren con SQLite en memoria (rápido) y con MySQL (completo). Algunas necesitan MySQL, porque el sistema usa consultas propias de ese motor.

El resultado se ve en el último salto (de Laravel 12 a 13): con la suite armada y cada versión ya pasada, ese salto no requirió tocar una sola línea de código.

## Los saltos

| Salto | PHP | PHPUnit | Qué hubo que cambiar |
|---|---|---|---|
| 5.8 → 6 | 7.4 | 7.5 | Solo la versión del framework. |
| 6 → 7 | 7.4 | 8.5 | `Handler` de excepciones: `Exception` pasa a `Throwable`. `facade/ignition` reemplaza a `filp/whoops`. `MAIL_DRIVER` pasa a `MAIL_MAILER`. |
| 7 → 8 | 7.4 | 9.6 | Los seeders pasan a `database/seeders` con namespace `Database\Seeders`, y cambia el autoload de `composer.json`. El paginado pasa a Tailwind: se vuelve a Semantic UI con `Paginator::defaultView('pagination::semantic-ui')`. |
| PHP 7.4 → 8.1 | 8.1 | 9.6 | Se cambia de PHP con el framework quieto (Laravel 8), para separar causas. |
| 8 → 9 | 8.1 | 9.6 | Paso previo: el middleware de mantenimiento se renombra a `PreventRequestsDuringMaintenance`. `TrustProxies` pasa a la clase del propio framework y se quita `fideloper/proxy`. `spatie/laravel-ignition` reemplaza a `facade/ignition`. `fakerphp/faker` reemplaza al abandonado `fzaninotto/faker`. La clase del PDF cambia de nombre (`Barryvdh\DomPDF\Facade\Pdf`). |
| 9 → 10 | 8.1 | 9.6 | `minimum-stability` pasa de `dev` a `stable`. |
| 10 → 11 | 8.3 (se cambió desde 8.1 antes del salto) | 10.5 | PHPUnit 10: configuración `phpunit.xml` nueva (`<source>` en lugar de `<filter>`). Se quita `beyondcode/laravel-dump-server`. Collision 8. |
| 11 → 12 | 8.3 | 11.5 | El paquete de PDF sube a la versión 3, porque la 2 no es compatible con Laravel 12. Los proveedores de datos de los tests pasan a ser `static` y se usan atributos `#[DataProvider]` en lugar de anotaciones. |
| 12 → 13 | 8.3 | 12 | Solo cambiaron las versiones en `composer.json` (`laravel/framework`, `laravel/tinker`, `phpunit/phpunit`). No hizo falta modificar código: los 53 tests pasaron sin cambios. |

Después del último salto, el workflow de GitHub Actions y el `Dockerfile` se actualizaron a PHP 8.3, y el workflow pasó a correr las pruebas también contra MySQL.

## Problemas encontrados

- **Laravel 5.8 no funciona con PHP 8.** Al modificar o borrar registros falla con "Unknown named parameter". Por eso se mantuvo PHP 7.4 hasta Laravel 8, y recién después se subió de PHP.
- **SQL propio de MySQL.** Tres cosas no corren en SQLite: `SET @csum=0` (saldo acumulado de la cuenta corriente), el `RIGHT JOIN` del PDF de la cuenta corriente, y un `ORDER BY nombre` ambiguo en `/insumos`. Por eso la suite completa se corre contra MySQL.
- **Esquema distinto al real.** La tabla `boletasVenta` exige `numPresupuestoVenta`, pero el controlador no lo completa. Una base antigua lo aceptaba y una base creada desde las migraciones no. Se corrigió completando el campo con `0` cuando la boleta no viene de un presupuesto.
- **Paginado roto en Laravel 8** (flecha gigante sin estilos). Lo detectó una revisión visual, no los tests: las pruebas no miran el aspecto.
- **Paquete de PDF.** Cada salto grande obligó a subir su versión y, en una de ellas, a cambiar el nombre de la clase en tres lugares (incluida la del PDF de compras, que no tiene test).

## Qué queda por hacer

- Un test para el PDF de la cuenta corriente de **compras**, que hoy no está cubierto.
- Reescribir las consultas exclusivas de MySQL para que todos los tests corran también en SQLite.
- Reemplazar las librerías FPDF/FPDI copiadas en `app/Libraries` por paquetes de Composer.
- Pasar el login a los guards nativos de Laravel, y sumar una API REST con Sanctum.
- Revisar a ojo los PDF después de cada actualización del paquete: los tests verifican que se genere un PDF, no que se vea bien.

## Cómo correr las pruebas

```bash
vendor/bin/phpunit                          # SQLite en memoria
vendor/bin/phpunit -c phpunit.mysql.xml     # MySQL (crear antes la base gestion_test, vacía)
```

Las pruebas con MySQL borran y recrean las tablas de `gestion_test`: nunca la apuntes a una base con datos.
