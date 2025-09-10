

---

# 🚀 Laboratorio 5: Operaciones CRUD con JSON y APIs

> **Materia:** Taller de Programación  
> **Tecnologías:** Laravel 11, PHP 8+, JSON, REST API

Este proyecto implementa una **API RESTful** para la gestión de tareas (Tasks) utilizando el framework Laravel. La persistencia de datos se realiza mediante un archivo JSON, aplicando el patrón de diseño **Repository** para una arquitectura limpia y mantenible.

---

## 🎯 Objetivos del Laboratorio

- Entender el flujo de operaciones **CRUD** (Create, Read, Update, Delete) en Laravel.
- Implementar persistencia básica usando **archivos JSON**.
- Familiarizarse con el desarrollo de **APIs REST**.
- Aplicar el patrón **Repository** para desacoplar la lógica de negocio de la fuente de datos.

---

## 📋 Estructura del Proyecto (CRUD para `Task`)

Cada tarea (`Task`) tiene la siguiente estructura:

```json
{
  "id": 1,
  "title": "Aprender Laravel",
  "completed": false
}
```

---

## 🛠️ Instalación y Configuración

### Prerrequisitos

- PHP 8.0 o superior
- Composer
- Git
- Visual Studio Code (Recomendado)

### Pasos para Ejecutar el Proyecto

1. **Clonar el repositorio:**
   ```bash
   git clone https://github.com/bibi567-ch/lab-laravel-crud.git
   cd lab-laravel-crud
   ```

2. **Instalar dependencias de Composer:**
   ```bash
   composer install
   ```

3. **Iniciar el servidor de desarrollo:**
   ```bash
   php artisan serve
   ```
   > El servidor estará disponible en: `http://127.0.0.1:8000`

---

## 🧪 Endpoints de la API

La API está accesible bajo el prefijo `/api`. A continuación, se listan todos los endpoints disponibles.

### Ruta de Prueba

- **`GET /api/hola`**
  - **Descripción:** Endpoint de prueba para verificar que la API está funcionando.
  - **Respuesta esperada:** `Hola Mundo`

### Operaciones CRUD para Tareas (`/api/tasks`)

| Método  | Endpoint            | Descripción                     | Cuerpo de Ejemplo (JSON)                     |
|---------|---------------------|---------------------------------|---------------------------------------------|
| `GET`   | `/api/tasks`        | Listar todas las tareas.        | *No requiere cuerpo*                        |
| `GET`   | `/api/tasks/{id}`   | Obtener una tarea por ID.       | *No requiere cuerpo*                        |
| `POST`  | `/api/tasks`        | Crear una nueva tarea.          | `{"title": "Nueva tarea", "completed": false}` |
| `PUT`   | `/api/tasks/{id}`   | Actualizar una tarea existente. | `{"title": "Tarea actualizada", "completed": true}` |
| `DELETE`| `/api/tasks/{id}`   | Eliminar una tarea.             | *No requiere cuerpo*                        |

---

## 🧩 Arquitectura y Patrones de Diseño

Este proyecto utiliza el patrón **Repository** para separar la lógica de acceso a datos de la lógica de negocio.

- **`TaskRepositoryInterface.php`**: Define el contrato para las operaciones CRUD.
- **`FileTaskRepository.php`**: Implementación concreta que usa un archivo JSON para persistencia.
- **`TaskController.php`**: Controlador que orquesta las peticiones HTTP y delega la lógica al repositorio.

La inyección de dependencias se configura en `AppServiceProvider.php`, lo que permite cambiar fácilmente la fuente de datos en el futuro.

---

## ✅ Tarea Final

- [x] Crear repositorio en GitHub.
- [x] Implementar todos los endpoints CRUD.
- [x] Probar cada endpoint con `curl` o Postman.
- [x] Crear un Pull Request (PR) y compartirlo en el grupo de WhatsApp para revisión.

---

## 💡 Consejos

- Puedes usar **Postman** o **Thunder Client** (extensión de VS Code) para probar la API de forma más visual.
- El archivo de datos se almacena en `storage/app/private/tasks.json`. ¡Puedes abrirlo para ver cómo se guardan las tareas!

---

**¡Gracias por revisar mi laboratorio!**  
*Desarrollado con 💙 y Laravel.*

---

