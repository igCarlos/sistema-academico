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
- 📦 **Gestión de Productos**: CRUD completo con código único, precio, stock y relación con categorías y marcas.
- 👥 **Gestión de Clientes**: CRUD completo con cédula / DNI y correo únicos, teléfono y dirección.
- ✅ **Validación de formularios** en el servidor y mensajes de confirmación (flash messages).
- 🚧 **Módulos en construcción** (Inventario, Ventas y Reportes) con una vista "Próximamente".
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
cp .env.example .env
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
| Inventario | 🚧 Próximamente | Control de existencias |
| Ventas | 🚧 Próximamente | Registro de ventas |
| Reportes | 🚧 Próximamente | Reportes y estadísticas |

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
| GET | `/inventario`, `/ventas`, `/reportes` | (mismo nombre) | Vista "Próximamente" |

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

Relaciones del modelo `Producto`: `categoria()` y `marca()` (`belongsTo`). En el formulario de alta solo se ofrecen categorías y marcas activas.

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

### Diagrama de relaciones

```
categorias 1 ──── N productos N ──── 1 marcas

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
│   │   ├── MarcaController.php
│   │   └── ProductoController.php
│   ├── Models/
│   │   ├── Categoria.php
│   │   ├── Cliente.php
│   │   ├── Marca.php
│   │   ├── Producto.php
│   │   └── User.php
│   └── Providers/
│       └── FortifyServiceProvider.php   # Vistas de login/registro y limitadores
├── config/
│   ├── adminlte.php              # Menú, logo y apariencia del panel
│   └── fortify.php               # Funcionalidades de autenticación
├── database/
│   ├── migrations/               # Usuarios, 2FA, passkeys, categorías, marcas, productos, clientes
│   └── seeders/
├── resources/
│   ├── css/adminlte.css
│   ├── js/adminlte.js
│   └── views/
│       ├── auth/                 # login, register
│       ├── categorias/           # index, create, edit, show
│       ├── clientes/             # index, create, edit, show
│       ├── marcas/               # index, create, edit, show
│       ├── productos/            # index, create, edit, show
│       ├── modulos/proximamente.blade.php
│       └── dashboard.blade.php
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

# Formatear el código con Laravel Pint
./vendor/bin/pint
```

## Hoja de ruta

- [x] Autenticación con Fortify
- [x] Panel de administración con AdminLTE
- [x] CRUD de Categorías
- [x] CRUD de Marcas
- [x] Módulo de Productos (relacionado con categorías y marcas)
- [x] Gestión de Clientes
- [ ] Control de Inventario
- [ ] Registro de Ventas
- [ ] Reportes y gráficos (Chart.js)
- [ ] Roles y permisos de usuario
- [ ] Pruebas automatizadas de los módulos

## Licencia

Este proyecto se distribuye bajo la licencia [MIT](https://opensource.org/licenses/MIT).
