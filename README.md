# 20 prácticas de PHP y SQL

Cuaderno del alumnado con **soluciones comentadas** para aprender programación backend con **PHP** y **MariaDB/MySQL**.

> **Ciclo Formativo de Grado Medio · Sistemas Microinformáticos y Redes (SMX)**
> Módulo de Aplicaciones web · Cataluña

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.11-003545?logo=mariadb&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-PSR--4-885630?logo=composer&logoColor=white)
![Nivel](https://img.shields.io/badge/nivel-inicial%20→%20proyecto-blue)

---

## 📖 Índice

- [Qué encontrarás](#-qué-encontrarás)
- [Requisitos](#-requisitos)
- [Puesta en marcha](#-puesta-en-marcha)
- [Estructura del repositorio](#-estructura-del-repositorio)
- [Las 20 prácticas](#-las-20-prácticas)
- [Seguridad: el hilo conductor](#-seguridad-el-hilo-conductor)
- [Normas de código](#-normas-de-código)
- [Cómo usar el material](#-cómo-usar-el-material)
- [Licencia](#-licencia)

---

## 🎯 Qué encontrarás

El repositorio reúne **20 prácticas progresivas** orientadas al backend. Se empieza por los fundamentos de PHP, se sigue con el diseño y las consultas de una base de datos MariaDB, se unen ambas cosas con **PDO** y se termina con **APIs REST** y **tres proyectos completos**:

- 🔐 una **API de incidencias** con tokens y roles,
- 🛒 una **tienda online** con carrito y transacciones,
- 📅 un **sistema de reservas de aulas** (proyecto final).

Todas las prácticas comparten la misma base de datos, **`institut`** (aulas, equipos, técnicos e incidencias), de modo que cada práctica aprovecha lo hecho en la anterior.

Cada práctica tiene dos partes:

| Parte | Contenido |
|------|-----------|
| 🟦 **Enunciado** | Contexto, objetivos, pasos a seguir, entrega y criterios de evaluación |
| 🟧 **Solución** | Misión principal del código, código completo y explicación **línea a línea** con los errores habituales |

✅ Todas las soluciones se han ejecutado con **PHP 8.3** y **MariaDB 10.11**.

> ℹ️ El código, los comentarios y los nombres de archivos y tablas están en catalán, como el cuaderno original.

---

## 🛠 Requisitos

| Herramienta | Para qué |
|------|-----------|
| **XAMPP** (Windows) o paquetes `php` y `mariadb-server` (Linux) | PHP 8.2 o posterior y MariaDB/MySQL |
| **Visual Studio Code** + extensión *PHP Intelephense* | Editor |
| Consola `mariadb`, **phpMyAdmin**, HeidiSQL o DBeaver | Cliente de base de datos |
| **Composer** | Práctica 17 (MVC y autoload PSR-4) |
| **curl** o **Postman** | Probar las APIs (prácticas 16 y 18) |

Comprueba la instalación:

```bash
php -v
mariadb --version
composer --version
```

---

## 🚀 Puesta en marcha

**1. Clona el repositorio**

```bash
git clone https://github.com/<usuario>/<repositorio>.git
cd <repositorio>
```

**2. Crea la base de datos** (necesaria a partir de la práctica 7)

```bash
mariadb -u root -p < practica06/crear_bd.sql
mariadb -u root -p institut < practica06/dades.sql
```

**3. Configura la conexión** en `practica11/config.php` (y en las prácticas posteriores que lo usen).
En XAMPP, normalmente el usuario es `root` sin contraseña.

**4. Ejecuta una práctica**

```bash
# Scripts de consola
cd practica02
php inventari.php

# Prácticas web: servidor integrado de PHP
cd practica12
php -S localhost:8000
# Abre http://localhost:8000 en el navegador
```

> También puedes copiar la carpeta de la práctica dentro de `htdocs` de XAMPP.

> ℹ️ Los valores aleatorios (hash de contraseñas, tokens, nombres de los archivos subidos) cambian en cada ejecución, así que no coincidirán exactamente con los de las soluciones.

---

## 📁 Estructura del repositorio

```
.
├── README.md
├── practiques_php_sql.pdf      # Cuaderno completo (enunciados + soluciones)
├── practica01/                 # Una carpeta por práctica
│   ├── hola.php
│   ├── index.php
│   └── estils.css
├── practica02/
│   └── inventari.php
├── ...
├── practica17/                 # Proyecto MVC con Composer
│   ├── composer.json
│   ├── public/index.php
│   ├── src/
│   └── vistes/
├── ...
└── practica20/
    ├── reserves.sql
    ├── reserves.php
    └── informe.php
```

---

## 📚 Las 20 prácticas

### Bloque 1 · PHP (1–5)

Consola y servidor integrado, arrays y control de flujo, funciones y archivos, POO con namespaces y formularios con validación.

| Núm. | Práctica | Contenidos | Nivel | Duración | Archivos principales |
|:---:|---|---|:---:|:---:|---|
| [01](./practica01) | Primer contacto con PHP: consola y servidor web | `php -v`, scripts en consola, `php -S`, variables, tipos, `var_dump`, interpolación, PHP dentro de HTML | Inicial | 2 h | `hola.php`, `index.php`, `estils.css` |
| [02](./practica02) | Informe de inventario: arrays y estructuras de control | Arrays indexados y asociativos, `foreach`, `if/elseif`, `match`, `for`, `while`, `array_filter`, `array_map`, `array_column`, `array_sum`, `usort`, `printf` | Inicial | 2 h 30 min | `inventari.php` |
| [03](./practica03) | Importar un CSV y generar un JSON: funciones y archivos | `declare(strict_types=1)`, funciones tipadas, parámetros opcionales y con nombre, `require`, `fopen`/`fgetcsv`, `json_encode`, `file_put_contents`, `TypeError` | Medio | 2 h 30 min | `funcions.php`, `importar.php` |
| [04](./practica04) | Modelo de inventario orientado a objetos | Clases, promoción de propiedades, `readonly`, `enum`, clases abstractas, interfaces, herencia, `static`, excepciones propias, namespaces, autoload | Medio | 3 h | `src/*.php`, `app.php` |
| [05](./practica05) | Formulario de incidencias: `$_GET`, `$_POST` y validación | Superglobales, GET y POST, validación en el servidor, `filter_var`, conservar valores, `htmlspecialchars`, ataques XSS | Medio | 3 h | `incidencia.php`, `estils.css` |

### Bloque 2 · SQL con MariaDB (6–10)

Diseño y creación de la base de datos, `SELECT`, agregados y `JOIN`, `UPDATE`/`DELETE` y transacciones, y administración.

| Núm. | Práctica | Contenidos | Nivel | Duración | Archivos principales |
|:---:|---|---|:---:|:---:|---|
| [06](./practica06) | Diseñar y crear la base de datos del inventario | `CREATE DATABASE`, `CREATE TABLE`, tipos de datos, `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL`, `UNIQUE`, `DEFAULT`, `CHECK`, `ENUM`, `FOREIGN KEY`, `INSERT` | Inicial | 3 h | `crear_bd.sql`, `dades.sql`, `errors.sql` |
| [07](./practica07) | Consultas al inventario: `SELECT` | `WHERE`, operadores, `IN`, `BETWEEN`, `LIKE`, `IS NULL`, `ORDER BY`, `LIMIT`, `DISTINCT`, alias, funciones, `CASE` | Medio | 2 h 30 min | `consultes.sql` |
| [08](./practica08) | Informes de gestión: funciones de agregado, `JOIN` y subconsultas | `COUNT`, `SUM`, `AVG`, `MIN`, `MAX`, `GROUP BY`, `HAVING`, `INNER JOIN`, `LEFT JOIN`, JOIN de varias tablas, subconsultas | Medio-avanzado | 3 h | `informes.sql` |
| [09](./practica09) | Mantenimiento de datos: `UPDATE`, `DELETE` y transacciones | `UPDATE`, `DELETE`, claves foráneas (`RESTRICT`, `CASCADE`, `SET NULL`), `START TRANSACTION`, `COMMIT`, `ROLLBACK` | Medio-avanzado | 2 h 30 min | `manteniment.sql` |
| [10](./practica10) | Administración: vistas, índices, usuarios, permisos y copias de seguridad | `CREATE VIEW`, `CREATE INDEX`, `CREATE USER`, `GRANT`, `REVOKE`, `SHOW GRANTS`, principio de mínimo privilegio, `mariadb-dump` | Avanzado | 3 h | `admin.sql`, `consulta.sql`, `tecnic.sql` |

### Bloque 3 · PHP con MariaDB (11–15)

PDO, CRUD completo, buscador con paginación e inyección SQL, login con sesiones y subida de archivos.

| Núm. | Práctica | Contenidos | Nivel | Duración | Archivos principales |
|:---:|---|---|:---:|:---:|---|
| [11](./practica11) | Conectar PHP con MariaDB: PDO y consultas preparadas | PDO, DSN, opciones de conexión, `query`, `prepare`/`execute`, parámetros, `fetch`, `fetchAll`, `fetchColumn`, `PDOException`, listados en HTML | Medio | 3 h | `config.php`, `bd.php`, `prova_connexio.php`, `equips.php` |
| [12](./practica12) | Gestión de equipos: crear, editar y borrar (CRUD) | `INSERT`/`UPDATE`/`DELETE` con PDO, `lastInsertId`, formulario para crear y editar, validación, errores de clave duplicada, patrón Post/Redirect/Get | Medio-avanzado | 4 h | `index.php`, `formulari.php`, `esborrar.php` |
| [13](./practica13) | Buscador con filtros y paginación, y ataques de inyección SQL | `LIKE` con parámetros, filtros combinados, orden con lista blanca, `LIMIT`/`OFFSET` con `bindValue`, `http_build_query`, inyección SQL | Avanzado | 3 h 30 min | `cerca.php`, `injeccio.php` |
| [14](./practica14) | Acceso a la intranet: usuarios, contraseñas y sesiones | `password_hash`, `password_verify`, `session_start`, `$_SESSION`, `session_regenerate_id`, roles, páginas protegidas, logout, cookies seguras, token CSRF | Avanzado | 4 h | `auth.php`, `login.php`, `panell.php`, `usuaris.php`, `logout.php` |
| [15](./practica15) | Incidencias con archivos adjuntos: subida segura de archivos | `multipart/form-data`, `$_FILES`, códigos de error, límites de tamaño, tipo MIME con `finfo`, nombres aleatorios, `move_uploaded_file`, `ALTER TABLE` | Avanzado | 3 h | `adjunts.sql`, `nova.php` |

### Bloque 4 · APIs y proyectos (16–20)

API REST en JSON, MVC con Composer, API con tokens, tienda con transacciones y reservas de aulas.

| Núm. | Práctica | Contenidos | Nivel | Duración | Archivos principales |
|:---:|---|---|:---:|:---:|---|
| [16](./practica16) | API REST de equipos en JSON | Router con `php -S`, `$_SERVER['REQUEST_METHOD']`, `php://input`, `json_decode`/`json_encode`, `http_response_code`, códigos 200/201/204/400/404/405/409/422, pruebas con curl | Avanzado | 4 h | `api.php` |
| [17](./practica17) | Organizar el proyecto: MVC, Composer y autoload PSR-4 | Patrón Modelo-Vista-Controlador, front controller, router con rutas, `composer.json`, PSR-4, namespaces, plantillas y layout | Avanzado | 4 h | `composer.json`, `public/index.php`, `src/`, `vistes/` |
| [18](./practica18) | **Proyecto 1** · API de incidencias con tokens y roles | Autenticación con tokens Bearer, hash SHA-256 de los tokens, caducidad, 401 y 403, máquina de estados con 409, `PATCH`, pruebas con curl | Proyecto | 6 h | `tokens.sql`, `nucli.php`, `api.php` |
| [19](./practica19) | **Proyecto 2** · Tienda online: carrito con sesiones y pedidos con transacciones | Carrito en `$_SESSION`, consultas `IN` con marcadores, heredoc, precios desde la BD, transacciones PDO (`beginTransaction`, `commit`, `rollBack`), `SELECT ... FOR UPDATE` | Proyecto | 6 h | `botiga.sql`, `cataleg.php`, `carret.php`, `confirmar.php` |
| [20](./practica20) | **Proyecto final** · Reservas de aulas | Integración de todo el cuaderno: sesiones y roles, CSRF, fechas y horas (`DateTime`, `TIME`), detección de solapamientos en SQL, parrilla generada con PHP, informes con `GROUP BY`, exportación a CSV | Proyecto final | 8 h | `reserves.sql`, `reserves.php`, `informe.php` |

**Duración total aproximada:** 72 h 30 min.

---

## 🔒 Seguridad: el hilo conductor

La seguridad no es un tema aparte: aparece en todas las prácticas desde el primer formulario.

| Amenaza | Cómo se trata | Prácticas |
|---|---|:---:|
| **XSS** (inyección de código en el navegador) | Escapar la salida con `htmlspecialchars` (función `e()`) | 5 y todas las prácticas web posteriores |
| **Inyección SQL** | Consultas preparadas con PDO y listas blancas para `ORDER BY` | 11, 13 y siguientes |
| **Contraseñas** | `password_hash` y `password_verify`, nunca en texto plano | 14, 20 |
| **Robo de sesión** | `session_regenerate_id` y cookies seguras | 14, 20 |
| **CSRF** | Token en los formularios que modifican datos | 14, 20 |
| **Subida de archivos** | Validación del tipo MIME real, tamaño máximo y nombres aleatorios | 15 |
| **Acceso a la API** | Tokens Bearer guardados como hash SHA-256, con caducidad y roles | 18 |
| **Integridad de los datos** | Claves foráneas, `CHECK`, transacciones y `SELECT ... FOR UPDATE` | 6, 9, 19 |
| **Mínimo privilegio en la BD** | Usuarios de MariaDB con solo los permisos necesarios | 10 |

---

## 📏 Normas de código

- **Una carpeta por práctica**: `practica01`, `practica02`… Archivos PHP en minúsculas y sin espacios.
- **Todos los datos del usuario** se validan en el servidor, se pasan al SQL con **consultas preparadas** y se muestran con `e()` (`htmlspecialchars`).
- Código bien indentado (**4 espacios**, estándar **PSR-12**) y **sin avisos de PHP**.

---

## 🧑‍🏫 Cómo usar el material

**Alumnado**
1. Lee el enunciado e intenta resolver la práctica por tu cuenta.
2. Solo después, compárala con la solución y lee la explicación línea a línea.
3. Fíjate en los **errores habituales**: es donde más se aprende.

**Profesorado**
- Cada enunciado incluye **criterios de evaluación** con puntuación.
- Las prácticas se pueden hacer en orden o escoger bloques según la programación del módulo.

---

## 📄 Licencia

Material docente para uso en el aula. <!-- Ej.: CC BY-NC-SA 4.0 -->
