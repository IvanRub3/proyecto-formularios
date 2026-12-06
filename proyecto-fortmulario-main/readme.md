# The Game Awards 2026 (Creado por Pedro Moreno, Iván Rubio y Hernán Romero.)

Proyecto de desarrollo web realizado para 2.º de Administración de Sistemas Informáticos en Red (ASIR).

Realizado por Pedro Moreno, Iván Rubio y Hernán Romero.

## Descripción

Aplicación web basada en The Game Awards 2026 que permite consultar los videojuegos nominados a través de un formulario PHP. El usuario puede introducir su nombre, seleccionar una categoría de premios, elegir su plataforma favorita y escribir un comentario.

## Funcionalidades

- Formulario de consulta de nominados.
- Selección entre cinco categorías de premios.
- Selección de plataforma favorita.
- Recogida de datos y comentarios del participante.
- Presentación de resultados mediante PHP.
- Diseño responsive con CSS.
- Cabecera y pie de página reutilizables.
- Despliegue mediante Docker Compose.

## Tecnologías utilizadas

| Tecnología | Función |
| --- | --- |
| HTML5 | Estructura de la página web |
| CSS3 | Diseño y estilos visuales |
| PHP 8.3 | Procesamiento de datos y lógica de la aplicación |
| Nginx | Servidor web |
| Docker | Ejecución mediante contenedores |
| Docker Compose | Configuración y gestión del servicio |
| Debian | Entorno de desarrollo |
| Visual Studio Code | Editor de código |

## Estructura orientativa del proyecto

```text
proyecto-formulario-main/
├── docker-compose.yml
├── README.md
└── app/
    ├── index.php
    ├── resultados.php
    ├── config.php
    ├── datos.php
    ├── funciones.php
    ├── estilos.css
    └── includes/
        ├── header.php
        └── footer.php
```

## Requisitos

- Docker instalado y en ejecución.
- Docker Compose disponible.
- Navegador web.
- Puerto 8080 libre.

## Instalación y ejecución

1. Descarga o clona el repositorio y abre una terminal en la raíz del proyecto.
2. Inicia el contenedor:

   ```bash
   docker compose up -d
   ```

3. Comprueba el estado del servicio:

   ```bash
   docker compose ps
   ```

4. Abre en el navegador [http://localhost:8080](http://localhost:8080).

El proyecto utiliza la imagen `webdevops/php-nginx-dev:8.3` y publica el puerto 80 del contenedor en el puerto 8080 del equipo anfitrión de Docker.

## Funcionamiento

1. Introducir el nombre del participante.
2. Seleccionar una categoría de premios.
3. Elegir la plataforma favorita.
4. Escribir un comentario.
5. Pulsar el botón **Consultar nominados** para acceder a los resultados.

## Comandos útiles

| Comando | Descripción |
| --- | --- |
| `docker compose up -d` | Iniciar el servicio |
| `docker compose down` | Detener y eliminar los contenedores del proyecto |
| `docker compose restart` | Reiniciar el servicio |
| `docker compose ps` | Consultar el estado |
| `docker compose logs` | Consultar los registros |

## Comprobación del despliegue

Para verificar que el servidor entrega correctamente la hoja de estilos:

```bash
curl -I http://localhost:8080/estilos.css
```

La respuesta debe incluir:

```text
HTTP/1.1 200 OK
Content-Type: text/css
```

Si los estilos no aparecen, comprueba que el archivo se llama `estilos.css`, que está dentro de `app` y que la ruta indicada en `header.php` coincide con su nombre. Recarga el navegador con `Ctrl + F5`.

## Objetivos de aprendizaje

- Desarrollar una aplicación web con PHP, HTML y CSS.
- Trabajar con formularios y procesar datos introducidos por el usuario.
- Organizar el código en diferentes archivos reutilizables.
- Desplegar una aplicación web mediante contenedores Docker.
- Comprobar el funcionamiento del servidor web y resolver errores de configuración.
