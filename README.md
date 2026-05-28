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
1. Descarga [XAMPP](https://www.apachefriends.org/) — incluye PHP y SQLite
2. Con PHP standalone: descarga desde [windows.php.net](https://windows.php.net/download/) y habilita `extension=pdo_sqlite` en `php.ini`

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
