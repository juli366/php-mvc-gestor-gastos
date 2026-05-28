# Gestor de Gastos — PHP MVC

Aplicación web para registrar y visualizar ingresos y gastos mensuales, con resumen por categoría y balance mensual.

## Características

- Registro de gastos e ingresos con categoría y fecha
- Categorías con íconos y colores diferenciados
- Balance mensual (ingresos − gastos)
- Resumen de gastos por categoría con barras de progreso
- Filtro por mes con selector desplegable
- Persistencia en SQLite

## Stack

- PHP 8.x (sin frameworks)
- Arquitectura MVC
- Bootstrap 5.3 + Bootstrap Icons (CDN)
- SQLite vía PDO

---

## Requisitos

### PHP 8.x + extensión pdo_sqlite

#### Windows

**Opción A — XAMPP (recomendado):**
1. Descarga e instala [XAMPP](https://www.apachefriends.org/)
2. SQLite y `pdo_sqlite` ya vienen habilitados — no se requiere configuración adicional

**Opción B — PHP standalone:**
1. Descarga el zip de [windows.php.net](https://windows.php.net/download/) (elige *Thread Safe*)
2. Descomprime y agrega la carpeta al `PATH` del sistema
3. En la carpeta de PHP, copia `php.ini-development` → `php.ini`
4. Abre `php.ini` y descomenta estas líneas (quita el `;` inicial):
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```
5. Verifica con `php -m | findstr sqlite`

#### Linux (Ubuntu/Debian)
```bash
sudo apt update
sudo apt install php8.3 php8.3-sqlite3 -y
php --version
```

#### macOS
```bash
brew install php
php --version
# pdo_sqlite viene incluido con la instalación de Homebrew
```

---

## Instalación y ejecución

```bash
# 1. Clona el repositorio
git clone https://github.com/juli366/php-mvc-gestor-gastos.git
cd php-mvc-gestor-gastos

# 2. Crea el directorio de base de datos
mkdir -p db

# 3. Inicia el servidor de desarrollo
php -S localhost:8006

# 4. Abre en el navegador
# http://localhost:8006
```

> **Nota:** La base de datos SQLite (`db/gastos.sqlite`) se crea automáticamente al primer acceso.

## Estructura del proyecto

```
php-mvc-gestor-gastos/
├── index.php                  # Front controller / router
├── controllers/
│   └── GastosController.php
├── models/
│   └── GastoModel.php
├── db/                        # SQLite (ignorado por git)
└── views/
    ├── layout/
    │   ├── header.php
    │   └── footer.php
    └── gastos/
        └── index.php
```
