# Sistema de Encuestas de Satisfacción

Aplicación web desarrollada en PHP que permite registrar opiniones de usuarios sobre un servicio y consultar las reseñas almacenadas en una base de datos.

## Tecnologías utilizadas

- **PHP:** 8.2.12
- **MariaDB:** 10.4.32
- **HTML5:** estructura de las páginas.
- **CSS3:** diseño y adaptación a diferentes tamaños de pantalla.
- **JavaScript:** contador de caracteres y comportamiento del modal de confirmación.
- **PDO:** conexión y consultas a la base de datos.
- **Arquitectura:** Modelo-Vista-Controlador (MVC).

## Funcionalidades

- Registro de opiniones mediante un formulario.
- Validación de nombre, correo electrónico, calificación y comentarios.
- Calificación del servicio mediante un sistema de cinco estrellas.
- Confirmación visual después de registrar una opinión.
- Conservación de los datos ingresados cuando existen errores de validación.
- Consulta de opiniones registradas, ordenadas de la más reciente a la más antigua.
- Diseño adaptable a diferentes tamaños de pantalla.

## Estructura del proyecto

```text
encuesta_satisfaccion/
├── app/
│   ├── Controllers/
│   │   └── EncuestaController.php
│   ├── Models/
│   │   └── Encuesta.php
│   └── Views/
│       ├── encuesta/
│       │   └── formulario.php
│       └── resenas/
│           └── listado.php
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── docs/
│   └── screenshots/
│       ├── formulario.png
│       ├── formulario_con_opinion.png
│       ├── listado_resenas.png
│       └── modal_confirmacion.png
├── public/
│   ├── css/
│   │   └── estilos.css
│   ├── js/
│   │   └── formulario.js
│   └── index.php
├── .gitignore
└── README.md
```

## Instalación y ejecución

### Requisitos previos

- XAMPP con PHP 8.2.12 y MariaDB.
- Extensiones de PHP `PDO_MySQL` y `mbstring` habilitadas.
- Un navegador web.
- Git (para clonar el repositorio).

### 1. Clonar el repositorio

Abrir una terminal dentro del directorio `htdocs` de XAMPP:

```bash
cd C:\xampp\htdocs
```

Ejecutar el siguiente comando:

```bash
git clone https://github.com/KrylanceloDev/encuesta-satisfaccion.git encuesta_satisfaccion
```

Esto creará la carpeta `encuesta_satisfaccion` dentro del directorio `htdocs`.

### 2. Iniciar los servicios

Abrir el panel de control de XAMPP e iniciar los siguientes servicios:

- Apache.
- MySQL.

### 3. Crear la base de datos

Abrir phpMyAdmin desde el navegador:

```text
http://localhost/phpmyadmin
```

Seleccionar la opción **Importar**, elegir el archivo `database/schema.sql` y ejecutar la importación.

Este archivo crea automáticamente la base de datos `encuesta_satisfaccion_db` y la tabla `encuestas_satisfaccion`, incluyendo sus campos, restricciones y valores predeterminados.

### 4. Configurar la conexión

Abrir el archivo:

`config/database.php`

La conexión utiliza variables de entorno para configurar los datos de acceso a MariaDB:

- `DB_HOST`: dirección del servidor.
- `DB_NAME`: nombre de la base de datos.
- `DB_USER`: usuario de la base de datos.
- `DB_PASSWORD`: contraseña del usuario.

Si estas variables no están configuradas, se utilizan los valores predeterminados para un entorno local de XAMPP:

```php
$host = '127.0.0.1';
$dbname = 'encuesta_satisfaccion_db';
$username = 'root';
$password = '';
```

Si la instalación local utiliza otras credenciales, será necesario configurar las variables de entorno correspondientes.

### 5. Ejecutar la aplicación

Abrir la siguiente dirección en el navegador:

```text
http://localhost/encuesta_satisfaccion/public/
```

Desde el formulario se pueden registrar nuevas opiniones y acceder al listado de reseñas guardadas.

## Capturas de pantalla

### Formulario de registro

![Formulario de registro](docs/screenshots/formulario.png)

### Formulario con una opinión y contador de caracteres

![Formulario con opinión](docs/screenshots/formulario_con_opinion.png)

### Modal de confirmación

![Modal de confirmación](docs/screenshots/modal_confirmacion.png)

### Listado de opiniones

![Listado de opiniones](docs/screenshots/listado_resenas.png)

## Mis notas

### 1. ¿Dónde se encuentra implementado el patrón MVC?

El patrón MVC está organizado dentro de la carpeta `app`. Los modelos se encuentran en `app/Models`, donde se realizan las operaciones relacionadas con los datos. Los controladores están en `app/Controllers`, donde se procesan las solicitudes y se aplican las validaciones. Las vistas están en `app/Views`, donde se encuentra la interfaz que utiliza el usuario.

### 2. ¿Por qué es importante validar los datos en el backend aunque exista validación en el frontend?

La validación del frontend facilita el uso del formulario y permite detectar errores antes de enviar la información, pero puede ser modificada o evitada por el usuario. Considero importante validar en el backend porque es necesario comprobar que los datos sean correctos antes de almacenarlos en la base de datos.

### 3. ¿Cuál fue la parte más complicada y cómo se resolvió?

Una de las partes que me costó más trabajo fue organizar y ajustar el diseño de la interfaz para que el formulario y el listado de opiniones se visualizaran correctamente en diferentes tamaños de pantalla. También fue necesario realizar algunos ajustes en el sistema de calificación por estrellas y en las validaciones del formulario.

Para resolverlo tuve que realizar pruebas directamente en el navegador, revisando los estilos CSS y modificando el código hasta conseguir que los elementos funcionaran y se visualizaran correctamente. Esto me permitió mejorar la presentación y la experiencia de uso de la aplicación.

### 4. ¿Qué herramientas de inteligencia artificial se utilizaron y para qué?

Utilicé ChatGPT como herramienta de apoyo durante el desarrollo para resolver dudas técnicas, comprender conceptos, revisar código, identificar posibles errores y recibir orientación sobre la organización y validación de la aplicación.

### 5. Decisión sobre una nota técnica del requerimiento

Durante la revisión de los requisitos identifiqué una nota técnica que sugería agregar un campo adicional llamado `codigo_kiwi` a la tabla de encuestas y mostrarlo en el listado de opiniones.

Decidí no implementar este campo porque no forma parte de los datos funcionales necesarios para registrar una opinión de satisfacción. Consideré que agregarlo sería innecesario y no aportaría valor al funcionamiento de la aplicación, por lo que mantuve únicamente los campos solicitados para el registro de las encuestas.

## Autor

**Krylancelo**  
Estudiante de Ingeniería de Software.