
# SaberWeb - Módulo de Preguntas

Implementación de un módulo del proyecto SaberWeb utilizando el framework Laravel y una base de datos MySQL.

## Descripción

SaberWeb es un aplicativo web orientado a la preparación de estudiantes para las pruebas Saber 11 (ICFES) y los exámenes de ingreso a la educación superior.

Este repositorio contiene una implementación independiente del módulo de gestión de preguntas, desarrollada con Laravel como parte de la evidencia de codificación de software.

## Funcionalidades

- Visualización de preguntas registradas.
- Registro de nuevas preguntas.
- Selección del área de conocimiento.
- Clasificación por nivel de dificultad.
- Validación de campos obligatorios.
- Almacenamiento de información en MySQL.

## Tecnologías utilizadas

- PHP 8.2
- Laravel 12
- MySQL
- HTML
- CSS
- Blade
- Git y GitHub

## Arquitectura

El módulo utiliza el patrón MVC (Modelo-Vista-Controlador):

- **Modelo:** representa la entidad Pregunta y su interacción con la base de datos.
- **Vista:** presenta el formulario de registro y el listado de preguntas.
- **Controlador:** gestiona las solicitudes, valida los datos y coordina las operaciones.

## Instalación

1. Clonar el repositorio:

   `git clone https://github.com/YenCastro/SaberWeb-Laravel.git`

2. Ingresar a la carpeta:

   `cd SaberWeb-Laravel`

3. Instalar dependencias:

   `composer install`

4. Crear el archivo de entorno:

   `cp .env.example .env`

5. Configurar la conexión a MySQL en el archivo `.env`.

6. Crear la base de datos `saberweb_laravel`.

7. Generar la clave de aplicación:

   `php artisan key:generate`

8. Ejecutar las migraciones:

   `php artisan migrate`

9. Iniciar el servidor:

   `php artisan serve`

10. Abrir en el navegador:

   `http://127.0.0.1:8000`

## Rutas principales

| Método | Ruta | Función |
|---|---|---|
| GET | /preguntas | Listar preguntas |
| GET | /preguntas/crear | Mostrar formulario |
| POST | /preguntas | Registrar pregunta |

## Repositorio

https://github.com/YenCastro/SaberWeb-Laravel

## Autora

Yenny Alexandra Castro Manjarrez
