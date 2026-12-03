# JennyHires — Mini ATS (Seguimiento de Candidatos)

Aplicación web para la gestión de candidatos y seguimiento de postulaciones por vacante y estado, desarrollada con **PostgreSQL**, **PHP (PDO)** y **HTML/JavaScript vanilla**.

---

## Estructura del Proyecto

```text
PRUEBA/
├── database/
│   ── Datos_prueba.sql                  # Datos iniciales de prueba
│   ├── DB_JENNYHIRES.sql                # Creación de tablas (tab_areas, tab_vacante, tab_candidatos, tab_postulaciones)
│   ├── fun_insert_candidato.sql  # Funciones PL/pgSQL almacenadas en el motor
│   ├── fun_insert_postulacion.sql  # Funciones PL/pgSQL almacenadas en el motor
├── backend/
│   ├── config.php                # Conexión PDO a PostgreSQL y configuración JSON/CORS
│   ├── helpers.php               # Utilidades de respuesta JSON y catálogo de estados
│   ├── vacantes.php              # Endpoint GET para listar vacantes activas
│   ├── candidatos.php            # Endpoints GET (listar) y POST (crear candidato/postulación)
│   └── postulaciones.php         # Endpoint GET con filtros por vacante y estado
├── frontend/
│   ├── index.html                # Interfaz de registro, listado y filtros
│   └── app.js                    # Lógica cliente con fetch
└── README.md
```

---

## 1. Requisitos Previos

- **Servidor Web Apache** (XAMPP, Laragon, WAMP o Apache nativo)
- **PHP** 8.0 o superior con la extensión `pdo_pgsql` habilitada en `php.ini`
- **PostgreSQL** 13 o superior

---

## 2. Pasos para Instalar y Correr el Proyecto

### Paso 1: Ubicar el proyecto en Apache
Copia la carpeta del proyecto (por ejemplo `PRUEBA`) dentro del directorio público de tu servidor Apache (`htdocs` en XAMPP o `www` en Laragon/WAMP).

### Paso 2: Crear la base de datos y ejecutar los scripts SQL
1. Abre **pgAdmin** o la terminal `psql` y crea la base de datos `DB_JENNYHIRES`:
   ```sql
   CREATE DATABASE "DB_JENNYHIRES";
   ```
   *(Nota: Si la creas en minúsculas sin comillas, PostgreSQL la guardará como `db_jennyhires`; asegúrate de que coincida con el nombre configurado en `backend/config.php`).*

2. Ejecuta en orden los archivos ubicados en la carpeta `database/`:
   - `database/DB_JENNYHIRES.sql` (crea las tablas, llaves foráneas, restricciones `CHECK` e índices).
   - `database/fun_insert_candidato.sql` (crea las funciones PL/pgSQL para inserción controlada).
   - `database/Datos_prueba.sql` (carga áreas, vacantes, candidatos y postulaciones de ejemplo).


### Paso 3: Verificar la conexión en PHP
Abre `backend/config.php` y confirma que las credenciales coincidan con tu instancia local de PostgreSQL:
```php
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'DB_JENNYHIRES';
$user = getenv('DB_USER') ?: 'postgres';
$password = getenv('DB_PASS') ?: '';
```

### Paso 4: Ejecutar la aplicación
1. Inicia el servicio de **Apache** y verifica que **PostgreSQL** esté corriendo.
2. Abre tu navegador e ingresa a:
   ```text
   http://localhost/PRUEBA/frontend/
   ```

---

## 3. Qué Mejoraría si Tuviera Más Tiempo

- **Experiencia de usuario en el Frontend:** Mejoraría primero que nada la interfaz visual para hacerla mucho más amigable, intuitiva y atractiva para el usuario final (por ejemplo, con cambio de estado rápido directamente desde la tabla, feedback visual más rico y mejor distribución de vistas).
- **Vistas de listado separadas:** Implementaría un listado más limpio e independiente para cada tabla (`áreas`, `vacantes`, `candidatos` y `postulaciones`) para facilitar la navegación y administración de cada entidad por separado.
- **CRUD completo mediante funciones almacenadas en PostgreSQL:** Implementaría el CRUD completo (crear, leer, actualizar y eliminar) para todas las tablas utilizando funciones directamente en el motor de base de datos (PL/pgSQL), siguiendo el mismo patrón aplicado en el registro de candidatos, y consumiría esas funciones desde el backend para reducir la exposición de consultas directas y disminuir vulnerabilidades ante posibles ataques.

---

## 4. Uso de Herramientas de Inteligencia Artificial

Para el desarrollo de este proyecto sí utilicé herramientas de Inteligencia Artificial como apoyo en dos aspectos puntuales:

1. **Replicación de estructura y lógica base:** Creé inicialmente la lógica y estructura del módulo de **candidatos** (conectando funciones directamente en PostgreSQL con el backend en PHP) y utilicé la IA para que, basándose en ese archivo y en mi misma lógica, generara los archivos similares para los demás endpoints y la conexión con el frontend.
2. **Documentación:** Utilicé la IA para estructurar y redactar este archivo `README.md` de manera clara y ordenada.