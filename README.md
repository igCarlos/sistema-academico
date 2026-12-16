# MarketPro — Sistema de Gestión Comercial

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-4-3C8DBC)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)
![License](https://img.shields.io/badge/licencia-MIT-green)

**MarketPro** es una aplicación web para la gestión comercial de productos, inventario y ventas. Está construida con **Laravel 13**, usa **Laravel Fortify** para la autenticación y **AdminLTE 4** para el panel de administración.

---

## Tabla de contenidos

- [Características](#características)
- [Stack tecnológico](#stack-tecnológico)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Configuración de la base de datos](#configuración-de-la-base-de-datos)
- [Ejecución en desarrollo](#ejecución-en-desarrollo)
- [Módulos del sistema](#módulos-del-sistema)
- [Rutas principales](#rutas-principales)
- [Modelo de datos](#modelo-de-datos)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Autenticación y seguridad](#autenticación-y-seguridad)
- [Pruebas y calidad de código](#pruebas-y-calidad-de-código)
- [Hoja de ruta](#hoja-de-ruta)
- [Licencia](#licencia)

---

## Características

- 🔐 **Autenticación completa** con Laravel Fortify: inicio de sesión, registro, recuperación de contraseña, autenticación en dos pasos (2FA) y passkeys (WebAuthn).
- 📊 **Panel principal (dashboard)** con bienvenida al usuario conectado y accesos rápidos a los módulos.
- 🗂️ **Gestión de Categorías**: CRUD completo (listar, crear, ver, editar y eliminar).
- 🏷️ **Gestión de Marcas**: CRUD completo (listar, crear, ver, editar y eliminar).
- 📦 **Gestión de Productos**: CRUD completo con código único, precio, stock y relación con categorías y marcas. Permite **crear categorías y marcas al vuelo** desde el propio formulario (botón **+**), sin salir de la página.
- 📋 **Control de Inventario**: entradas, salidas y ajustes de stock con historial (kardex) por producto, resumen del valor del inventario y alertas de stock bajo.
- 👥 **Gestión de Clientes**: CRUD completo con cédula / DNI y correo únicos, teléfono y dirección.
- ✅ **Validación de formularios** en el servidor y mensajes de confirmación (flash messages) que se cierran solos a los 4 segundos o con la ✕.
- 🚧 **Módulos en construcción** (Ventas y Reportes) con una vista "Próximamente".
- 🎨 **Interfaz administrativa** basada en AdminLTE 4, Bootstrap 5 y Bootstrap Icons.
- 🛡️ **Rutas protegidas**: todos los módulos requieren una sesión iniciada.

## Stack tecnológico

| Capa | Tecnología |
|------|------------|
| Lenguaje | PHP 8.3+ |
| Framework | Laravel 13 |
| Autenticación | Laravel Fortify |
| Panel de administración | AdminLTE 4 (`colorlibhq/adminlte-laravel`) |
| Estilos / UI | Bootstrap 5.3, Bootstrap Icons, Tailwind CSS 4, Sass |
| Librerías JS | Chart.js, FullCalendar, jsVectorMap, SortableJS, OverlayScrollbars |
| Empaquetado de assets | Vite 8 + `laravel-vite-plugin` |
| Base de datos | MySQL (también es compatible con SQLite) |
| Pruebas | PHPUnit 12 |
| Estilo de código | Laravel Pint |

## Requisitos

- PHP **8.3** o superior, con las extensiones `pdo_mysql`, `mbstring`, `openssl` y `fileinfo`
- Composer 2
- Node.js 20+ y npm
- MySQL 8 / MariaDB 10.6+ (o SQLite)

## Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/igCarlos/sistema-academico.git
cd sistema-academico

# 2. Instalar dependencias de PHP
composer install

# 3. Crear el archivo de entorno y generar la clave de la aplicación
# opción 1
cp .env.example .env
# opción 2
copy .env.example .env
php artisan key:generate

# 4. Instalar dependencias de frontend y compilar los assets
npm install
npm run build
```

> También puedes ejecutar `composer setup`, que realiza la instalación, crea el `.env`, genera la clave, ejecuta las migraciones y compila los assets en un solo paso.

## Configuración de la base de datos

Edita el archivo `.env` con los datos de tu servidor MySQL:

```dotenv
APP_NAME=MarketPro
APP_URL=http://localhost:8000
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_academico
DB_USERNAME=root
DB_PASSWORD=
```

Crea la base de datos `sistema_academico` y ejecuta las migraciones:

```bash
php artisan migrate
```

Opcionalmente, carga datos de prueba (crea un usuario de ejemplo):

```bash
php artisan db:seed
```

## Ejecución en desarrollo

```bash
# Servidor de Laravel
php artisan serve

# En otra terminal: Vite con recarga en caliente
npm run dev
```

O bien, todo junto con:

```bash
composer dev
```

Abre `http://localhost:8000`. La raíz redirige al inicio de sesión. Puedes crear una cuenta desde `/register`.

## Módulos del sistema

| Módulo | Estado | Descripción |
|--------|--------|-------------|
| Dashboard | ✅ Disponible | Resumen general y accesos rápidos |
| Categorías | ✅ Disponible | CRUD de categorías de productos |
| Marcas | ✅ Disponible | CRUD de marcas de productos |
| Productos | ✅ Disponible | Catálogo de productos con categoría, marca, precio y stock |
| Clientes | ✅ Disponible | Registro de clientes identificados por cédula / DNI |
| Inventario | ✅ Disponible | Entradas, salidas, ajustes de stock y kardex por producto |
| Ventas | 🚧 Próximamente | Registro de ventas |
| Reportes | 🚧 Próximamente | Reportes y estadísticas |

### Inventario

El stock de cada producto se modifica mediante **movimientos de inventario**:

| Tipo | Efecto sobre el stock | Ejemplos |
|------|-----------------------|----------|
| **Entrada** | Suma la cantidad indicada | Compras a proveedor, devoluciones |
| **Salida** | Resta la cantidad indicada (no permite stock negativo) | Mermas, productos dañados, consumo interno |
| **Ajuste** | Reemplaza el stock por el conteo físico | Inventario físico, corrección de diferencias |

- La pantalla principal muestra el **resumen** (productos, unidades, valor del inventario = stock × precio, productos con stock bajo) y la tabla de existencias con búsqueda y filtros (*stock bajo* / *agotados*).
- Se considera **stock bajo** un stock de 5 unidades o menos (constante `InventarioController::STOCK_MINIMO`).
- Cada producto tiene su **kardex**: el historial de movimientos con fecha, tipo, cantidad, stock anterior, stock nuevo, motivo y usuario que lo registró.
- Los movimientos **no se editan ni eliminan**, para conservar un historial confiable. Los errores se corrigen con un nuevo ajuste.
- Cada movimiento se guarda dentro de una transacción con bloqueo del producto, para evitar inconsistencias si dos usuarios registran movimientos al mismo tiempo.

> Nota: el formulario de edición de productos todavía permite cambiar el stock directamente. Ese cambio no queda en el kardex, así que se recomienda usar el módulo de Inventario.

## Rutas principales

Todas las rutas, excepto las de autenticación, están protegidas con el middleware `auth`.

| Método | URI | Nombre | Acción |
|--------|-----|--------|--------|
| GET | `/` | — | Redirige a `login` |
| GET | `/login` · `/register` | `login` · `register` | Vistas de autenticación (Fortify) |
| GET | `/dashboard` | `dashboard` | Panel principal |
| GET | `/categorias` | `categorias.index` | Listado de categorías |
| GET | `/categorias/create` | `categorias.create` | Formulario de alta |
| POST | `/categorias` | `categorias.store` | Guardar categoría |
| GET | `/categorias/{categoria}` | `categorias.show` | Detalle |
| GET | `/categorias/{categoria}/edit` | `categorias.edit` | Formulario de edición |
| PUT/PATCH | `/categorias/{categoria}` | `categorias.update` | Actualizar |
| DELETE | `/categorias/{categoria}` | `categorias.destroy` | Eliminar |
| — | `/marcas/...` | `marcas.*` | Mismo esquema de recursos que categorías |
| — | `/productos/...` | `productos.*` | Mismo esquema de recursos que categorías |
| — | `/clientes/...` | `clientes.*` | Mismo esquema de recursos que categorías |
| GET | `/inventario` | `inventario.index` | Resumen y existencias (filtros `buscar` y `estado`) |
| GET | `/inventario/create` | `inventario.create` | Formulario de movimiento (`?producto={id}` lo preselecciona) |
| POST | `/inventario` | `inventario.store` | Registrar movimiento y actualizar el stock |
| GET | `/inventario/{producto}` | `inventario.show` | Kardex del producto |
| GET | `/ventas`, `/reportes` | (mismo nombre) | Vista "Próximamente" |

`POST /categorias` y `POST /marcas` responden en JSON (`201` con `id`, `nombre` y `mensaje`) cuando la petición es AJAX (`Accept: application/json`). Esto lo usa la creación rápida desde el formulario de productos.

Para ver la lista completa:

```bash
php artisan route:list
```

## Modelo de datos

### `categorias` y `marcas`

Ambas tablas tienen la misma estructura:

| Campo | Tipo | Reglas |
|-------|------|--------|
| `id` | bigint (PK) | Autoincremental |
| `nombre` | varchar(100) | Obligatorio, máximo 100 caracteres |
| `descripcion` | text | Opcional, máximo 1000 caracteres |
| `activo` | boolean | Obligatorio, por defecto `true` |
| `created_at` / `updated_at` | timestamp | Automáticos |

### `productos`

| Campo | Tipo | Reglas |
|-------|------|--------|
| `id` | bigint (PK) | Autoincremental |
| `codigo` | varchar(50) | Obligatorio, **único** |
| `nombre` | varchar(150) | Obligatorio |
| `descripcion` | text | Opcional, máximo 1000 caracteres |
| `precio` | decimal(10,2) | Obligatorio, mayor o igual a 0 (por defecto `0`) |
| `stock` | int unsigned | Obligatorio, entero mayor o igual a 0 (por defecto `0`) |
| `categoria_id` | bigint (FK → `categorias.id`) | Obligatorio; no se puede eliminar una categoría con productos |
| `marca_id` | bigint (FK → `marcas.id`) | Obligatorio; no se puede eliminar una marca con productos |
| `activo` | boolean | Obligatorio, por defecto `true` |
| `created_at` / `updated_at` | timestamp | Automáticos |

Relaciones del modelo `Producto`: `categoria()` y `marca()` (`belongsTo`) y `movimientos()` (`hasMany`). En el formulario de alta solo se ofrecen categorías y marcas activas.

### `clientes`

| Campo | Tipo | Reglas |
|-------|------|--------|
| `id` | bigint (PK) | Autoincremental |
| `documento` | varchar(20) | **Cédula / DNI**: obligatorio, **único**, solo números de 8 a 10 dígitos |
| `nombre` | varchar(100) | Obligatorio |
| `apellido` | varchar(100) | Obligatorio |
| `email` | varchar(150) | Opcional, formato de correo válido, **único** |
| `telefono` | varchar(20) | Opcional |
| `direccion` | varchar(255) | Opcional |
| `activo` | boolean | Obligatorio, por defecto `true` |
| `created_at` / `updated_at` | timestamp | Automáticos |

La cédula / DNI se guarda como texto para conservar los ceros a la izquierda. El modelo `Cliente` expone el atributo `nombre_completo` (nombre + apellido).

### `movimientos_inventario`

| Campo | Tipo | Reglas |
|-------|------|--------|
| `id` | bigint (PK) | Autoincremental |
| `producto_id` | bigint (FK → `productos.id`) | Obligatorio; no se puede eliminar un producto con movimientos |
| `user_id` | bigint (FK → `users.id`) | Usuario que registró el movimiento (queda en `null` si se elimina el usuario) |
| `tipo` | enum | `entrada`, `salida` o `ajuste` |
| `cantidad` | int unsigned | Mínimo 1 (entrada / salida) o 0 (ajuste = stock contado) |
| `stock_anterior` | int unsigned | Stock antes del movimiento |
| `stock_nuevo` | int unsigned | Stock después del movimiento |
| `motivo` | varchar(255) | Opcional |
| `created_at` / `updated_at` | timestamp | Automáticos |

El modelo `MovimientoInventario` expone `diferencia` (stock nuevo − stock anterior) y `color` (clase de Bootstrap según el tipo).

### Diagrama de relaciones

```
categorias 1 ──── N productos N ──── 1 marcas
                      │
                      1
                      │
                      N
            movimientos_inventario N ──── 1 users

clientes   (independiente, se relacionará con ventas)
```

### `users`

Tabla estándar de Laravel, ampliada con columnas para autenticación en dos pasos y una tabla `passkeys` para WebAuthn. También se incluyen las tablas de sistema `cache`, `jobs` y `sessions`.

## Estructura del proyecto

```
sistema-academico/
├── app/
│   ├── Actions/Fortify/          # Registro, actualización de perfil y contraseñas
│   ├── Http/Controllers/
│   │   ├── CategoriaController.php
│   │   ├── ClienteController.php
│   │   ├── InventarioController.php
│   │   ├── MarcaController.php
│   │   └── ProductoController.php
│   ├── Models/
│   │   ├── Categoria.php
│   │   ├── Cliente.php
│   │   ├── Marca.php
│   │   ├── MovimientoInventario.php
│   │   ├── Producto.php
│   │   └── User.php
│   └── Providers/
│       ├── AppServiceProvider.php       # Paginación con estilos de Bootstrap 5
│       └── FortifyServiceProvider.php   # Vistas de login/registro y limitadores
├── config/
│   ├── adminlte.php              # Menú, logo, apariencia y scripts del panel
│   └── fortify.php               # Funcionalidades de autenticación
├── database/
│   ├── migrations/               # Usuarios, 2FA, passkeys, categorías, marcas, productos, clientes, inventario
│   └── seeders/
├── resources/
│   ├── css/adminlte.css
│   ├── js/adminlte.js
│   └── views/
│       ├── auth/                 # login, register
│       ├── categorias/           # index, create, edit, show
│       ├── clientes/             # index, create, edit, show
│       ├── inventario/           # index (resumen), create (movimiento), show (kardex)
│       ├── marcas/               # index, create, edit, show
│       ├── partials/alertas.blade.php   # Mensajes flash reutilizables
│       ├── productos/            # index, create, edit, show
│       │   └── partials/modales-rapidos.blade.php   # Crear categoría/marca al vuelo
│       ├── modulos/proximamente.blade.php
│       └── dashboard.blade.php
├── public/js/alertas.js          # Cierre automático de los mensajes flash
├── routes/web.php
└── tests/                        # Pruebas Feature y Unit
```

## Autenticación y seguridad

La autenticación se gestiona con **Laravel Fortify** (`config/fortify.php`):

- Registro de usuarios y recuperación de contraseña.
- Actualización del perfil y de la contraseña.
- Autenticación en dos pasos (2FA) con confirmación.
- Passkeys (WebAuthn) para iniciar sesión sin contraseña.
- **Límites de intentos**: 5 intentos de inicio de sesión por minuto (por correo + IP), 5 para 2FA y 10 para passkeys.
- Tras iniciar sesión, el usuario es redirigido a `/dashboard`.
- Protección CSRF en todos los formularios y contraseñas cifradas con hashing.

## Pruebas y calidad de código

```bash
# Ejecutar las pruebas
composer test
# o
php artisan test

# Solo un módulo
php artisan test --filter=InventarioTest

# Formatear el código con Laravel Pint
./vendor/bin/pint
```

Las pruebas usan SQLite en memoria (`phpunit.xml`), así que no tocan la base de datos de desarrollo.

| Archivo | Qué cubre |
|---------|-----------|
| `tests/Feature/InventarioTest.php` | Vistas del módulo, entradas, salidas sin stock negativo, ajustes y acceso solo con sesión |
| `tests/Feature/CreacionRapidaTest.php` | Alta de categorías y marcas por AJAX (JSON y errores de validación) y modales en el formulario de productos |

## Hoja de ruta

- [x] Autenticación con Fortify
- [x] Panel de administración con AdminLTE
- [x] CRUD de Categorías
- [x] CRUD de Marcas
- [x] Módulo de Productos (relacionado con categorías y marcas)
- [x] Gestión de Clientes
- [x] Control de Inventario (entradas, salidas, ajustes y kardex)
- [x] Creación rápida de categorías y marcas desde productos
- [ ] Registro de Ventas
- [ ] Reportes y gráficos (Chart.js)
- [ ] Roles y permisos de usuario
- [ ] Pruebas automatizadas del resto de módulos (categorías, marcas, productos, clientes)

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](https://opensource.org/licenses/MIT).
