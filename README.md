# Sistema de Reservación de Eventos

Aplicación web en PHP para gestionar eventos y clientes y registrar qué cliente reserva qué evento. Está hecha en PHP 8 sin framework, con el patrón Modelo-Vista-Controlador, PDO con consultas preparadas y MySQL o MariaDB. La interfaz usa Bootstrap 5 y está en español.

El enunciado pide dos tablas, `Eventos` y `Clientes`. Para registrar reservaciones hace falta una tercera, `Reservaciones`, que une a las otras dos.

## Cómo ejecutarla

Hay tres formas de ejecutarla.

### Con XAMPP (Windows)

1. Copia la carpeta del proyecto a `C:\xampp\htdocs\ReservacionesPHP`.
2. Abre el panel de XAMPP y enciende Apache y MySQL.
3. En phpMyAdmin crea una base llamada `reservaciones` con cotejamiento `utf8mb4_unicode_ci`.
4. En una terminal, dentro de la carpeta del proyecto, ejecuta `C:\xampp\php\php.exe database\instalar.php`. Crea las tablas y carga datos de ejemplo. Si prefieres no usar la terminal, importa `database/schema.sql` desde phpMyAdmin.
5. Abre http://localhost/ReservacionesPHP/.

XAMPP trae el usuario `root` sin contraseña, que es lo que la configuración usa por defecto. Si tu MySQL tiene otras credenciales, cámbialas en `config/config.php` o con las variables de entorno `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS`.

### Con el servidor integrado de PHP

```bash
php database/instalar.php
php -S 127.0.0.1:8000 -t public public/index.php
```

Luego abre http://127.0.0.1:8000. Necesitas PHP 8.1 o superior con la extensión `pdo_mysql` y un MySQL o MariaDB encendido.

### Con Docker

```bash
docker compose up --build
```

Abre http://127.0.0.1:8090. El contenedor espera a que MySQL esté listo, crea las tablas y carga los datos de ejemplo. Para empezar sin datos, pon `SEED: "0"` en `compose.yaml`.

## Qué puedes hacer

- Crear, ver, editar y eliminar eventos, con búsqueda por nombre o ubicación.
- Crear, ver, editar y eliminar clientes, con búsqueda por nombre, apellido o correo.
- Registrar una reservación eligiendo un evento y un cliente, y cancelarla después.
- Ver en la ficha de cada evento quiénes lo reservaron, y en la de cada cliente qué eventos tiene.
- Ver en el inicio los totales y los próximos eventos.

Antes de borrar un evento o un cliente, la aplicación muestra una página de confirmación que indica cuántas reservaciones se perderán.

## Base de datos

```mermaid
erDiagram
    Eventos ||--o{ Reservaciones : "recibe"
    Clientes ||--o{ Reservaciones : "hace"
    Eventos {
        int evento_id PK
        varchar nombre
        varchar descripcion
        date fecha
        varchar ubicacion
    }
    Clientes {
        int cliente_id PK
        varchar nombre
        varchar apellido
        varchar email UK
        varchar telefono
    }
    Reservaciones {
        int evento_id PK,FK
        int cliente_id PK,FK
        timestamp fecha_reserva
    }
```

### Diccionario de datos

| Tabla | Campo | Tipo | Notas |
|---|---|---|---|
| Eventos | evento_id | INT UNSIGNED | Clave primaria, autoincremental |
| Eventos | nombre | VARCHAR(150) | Obligatorio |
| Eventos | descripcion | VARCHAR(500) | Opcional |
| Eventos | fecha | DATE | Obligatorio, con índice |
| Eventos | ubicacion | VARCHAR(150) | Obligatorio |
| Clientes | cliente_id | INT UNSIGNED | Clave primaria, autoincremental |
| Clientes | nombre | VARCHAR(100) | Obligatorio |
| Clientes | apellido | VARCHAR(100) | Obligatorio |
| Clientes | email | VARCHAR(150) | Obligatorio, único |
| Clientes | telefono | VARCHAR(20) | Obligatorio, de 7 a 15 dígitos |
| Reservaciones | evento_id | INT UNSIGNED | Clave foránea a Eventos, borrado en cascada |
| Reservaciones | cliente_id | INT UNSIGNED | Clave foránea a Clientes, borrado en cascada |
| Reservaciones | fecha_reserva | TIMESTAMP | Se llena sola con la fecha y hora del registro |

La clave primaria de `Reservaciones` es la pareja `(evento_id, cliente_id)`, así que la base misma impide que un cliente reserve dos veces el mismo evento, incluso si dos personas envían el formulario al mismo tiempo.

Los nombres de las tablas llevan mayúscula inicial tal como pide el enunciado. En MySQL sobre Linux los nombres de tabla distinguen mayúsculas, por eso el código siempre los escribe igual.

## Reglas de negocio

- Un cliente no puede reservar dos veces el mismo evento.
- No se puede reservar un evento cuya fecha ya pasó. El selector de la reservación no los ofrece, y el servidor también lo valida.
- El correo es único sin importar las mayúsculas: `Ana@x.com` y `ana@x.com` son el mismo. Se guarda en minúsculas.
- El teléfono se guarda sin espacios, guiones ni paréntesis. Se acepta un `+` inicial.
- Las fechas se validan como fechas reales: el 31 de febrero se rechaza.
- Un evento es «Próximo» si ocurre dentro de 3 días (ajustable en `config/config.php`) y «Pasado» si ya ocurrió.

## Estructura

```
app/
  Core/          Router, vistas, base de datos, CSRF, mensajes flash, validación
  Models/        Evento, Cliente, Reservacion: todo el SQL y las reglas
  Controllers/   Reciben la petición, llaman al modelo y eligen la vista
  Views/         Plantillas PHP con Bootstrap
config/          Credenciales y zona horaria (America/Guayaquil)
database/        schema.sql e instalar.php (tablas y datos de ejemplo)
docker/          Script de arranque del contenedor
docs/capturas/   Capturas de las pruebas y de la aplicación
public/          Punto de entrada (index.php), .htaccess y archivos estáticos
tests/           Pruebas de extremo a extremo
```

Cada petición entra por `public/index.php`, que registra las rutas. El `Router` elige un método de un controlador, el controlador valida los datos con el modelo y responde con una vista o con una redirección. Los modelos son los únicos que hablan con la base de datos.

### Rutas

| Método | Ruta | Qué hace |
|---|---|---|
| GET | `/` | Inicio con totales y próximos eventos |
| GET | `/eventos`, `/clientes`, `/reservaciones` | Listados, con `?q=` para buscar |
| GET | `/eventos/nuevo`, `/clientes/nuevo`, `/reservaciones/nueva` | Formularios de alta |
| POST | `/eventos`, `/clientes`, `/reservaciones` | Guardan un registro nuevo |
| GET | `/eventos/{id}`, `/clientes/{id}` | Ficha con sus reservaciones |
| GET, POST | `/eventos/{id}/editar`, `/clientes/{id}/editar` | Formulario de edición y su envío |
| GET, POST | `/eventos/{id}/eliminar`, `/clientes/{id}/eliminar` | Confirmación y borrado |
| GET, POST | `/reservaciones/{evento}/{cliente}/eliminar` | Confirmación y cancelación |

## Seguridad

- Todas las consultas usan sentencias preparadas con `ATTR_EMULATE_PREPARES` desactivado.
- La búsqueda usa `LOCATE` en lugar de `LIKE`, de modo que `%` y `_` se tratan como texto normal.
- Todo formulario POST lleva un token CSRF por sesión. Sin token válido, la respuesta es 400 y no se toca la base.
- Toda salida a HTML pasa por `htmlspecialchars` mediante la función `e()`.
- La cookie de sesión es `HttpOnly` y `SameSite=Lax`.
- Un error inesperado se registra en el log del servidor y la persona ve un mensaje general, sin detalles técnicos.

## Pruebas

```bash
DB_NAME=reservaciones_test php tests/run.php
```

El script borra y recrea las tablas de la base indicada, así que se niega a correr si el nombre no termina en `_test`. Levanta el servidor integrado de PHP y recorre la aplicación por HTTP, con cookie de sesión y token CSRF, como lo haría un navegador. No necesita Composer ni PHPUnit.

| Grupo | Qué comprueba |
|---|---|
| Inicio | Totales de los datos de ejemplo y que solo se listen eventos próximos |
| Eventos | Alta, edición, validaciones por campo, fecha imposible, búsqueda y caracteres `%` y `_` |
| Clientes | Correo en minúsculas, teléfono normalizado, correo repetido con otras mayúsculas, formatos inválidos |
| Reservaciones | Alta, duplicado, evento pasado, ids inexistentes, selector sin eventos pasados |
| Borrado | Cancelar conserva evento y cliente; borrar uno elimina sus reservaciones en cascada |
| Formularios | Los datos escritos se conservan tras un error y la edición abre con los valores actuales |
| Seguridad | POST sin token o con token falso, 404, 405, XSS escapado, inyección SQL en la búsqueda |

Son 30 pruebas y las 30 pasan.

En Windows con XAMPP, desde Git Bash, el comando es el mismo cambiando `php` por `/c/xampp/php/php.exe`. Antes hay que crear la base vacía `reservaciones_test`.

![Salida de las 30 pruebas, todas en ok](docs/capturas/01-pruebas.png)

### Capturas de la aplicación

Tomadas con la aplicación corriendo sobre los datos de ejemplo.

| Inicio | Eventos |
|---|---|
| ![Inicio con totales y próximos eventos](docs/capturas/02-inicio.png) | ![Lista de eventos con búsqueda](docs/capturas/03-eventos.png) |
| **Detalle de un evento** | **Clientes** |
| ![Ficha del evento con los clientes que lo reservaron](docs/capturas/04-detalle-evento.png) | ![Lista de clientes](docs/capturas/05-clientes.png) |
| **Reservaciones** | **Nueva reservación** |
| ![Lista de reservaciones](docs/capturas/06-reservaciones.png) | ![Formulario para registrar una reservación](docs/capturas/07-nueva-reservacion.png) |

En un teléfono de 390 px de ancho, las tablas se convierten en tarjetas y no hay desbordamiento horizontal:

<img src="docs/capturas/08-movil.png" alt="Lista de eventos en un teléfono de 390 px" width="300">

## Qué se verificó y qué no

Se probó en PHP 8.3.6 con MariaDB 10.11 y el servidor integrado de PHP: las 30 pruebas pasan sin avisos en el log, y se revisaron capturas reales en un navegador de escritorio y en uno de 390 px de ancho, sin desbordamiento horizontal. También se comprobó el cálculo de rutas cuando la aplicación vive en una subcarpeta, como en XAMPP. Después se volvieron a ejecutar en Windows con el PHP 8.5 y el MariaDB 10.11 de XAMPP, y las 30 pasaron; las capturas de arriba salen de esa ejecución.

No se ejecutó con Apache ni con MySQL 8.4, y el `Dockerfile` y el `compose.yaml` no se pudieron construir en el entorno donde se desarrolló. Sí se probó por separado el script `docker/entrypoint.sh`, tanto con la base disponible como con la base caída. Si Docker falla en tu máquina, el camino con XAMPP o con `php -S` usa el mismo código.

## Uso de inteligencia artificial

Este proyecto se desarrolló con la ayuda de IA por el tiempo, un asistente de IA de Anthropic. las pruebas y este documento. Durante las pruebas apareció un defecto: los formularios perdían los datos escritos después de un error. Se corrigió y se añadieron pruebas que lo cubren.
