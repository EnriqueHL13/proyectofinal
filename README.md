# Coffee World

Plataforma comunitaria para descubrir, compartir y valorar cafes de distintas partes del mundo. Los usuarios pueden agregar cafes al catálogo, editarlos, calificarlos y eliminarlos.

---

## Instrucciones de ejecución

### Requisitos

- [XAMPP](https://www.apachefriends.org/) con PHP 8.x y SQLite habilitado
- Navegador web moderno

### Pasos

1. Clona el repositorio dentro de la carpeta `htdocs` de XAMPP:

   ```bash
   cd /Applications/XAMPP/htdocs/projects
   git clone https://github.com/EnriqueHL13/proyectofinal.git
   ```

2. Asegúrate de que la carpeta `img/cafes/` tenga permisos de escritura:

   ```bash
   chmod 777 proyectofinal/img/cafes
   ```

3. Inicia Apache desde el panel de XAMPP.

4. Abre el navegador y visita:

   ```
   http://localhost/projects/proyectofinal/index.php
   ```

5. La base de datos SQLite (`database.db`) se crea automáticamente en la primera visita.

> **Nota Windows:** Cambia `localhost/projects/proyectofinal/` por la ruta equivalente en tu instalación de XAMPP (`C:\xampp\htdocs\...`).

---

## 📁 Estructura del proyecto

```
proyectofinal/
├── index.php          # Página de inicio con hero y presentación
├── catalogo.php       # Listado de cafes con búsqueda dinámica
├── new.php            # Formulario para agregar un cafe
├── edit.php           # Formulario para editar un cafe existente
├── detail.php         # Detalle completo de un cafe
├── delete.php         # Lógica de eliminación (POST)
├── about.php          # Página "Acerca de"
├── database.db        # Base de datos SQLite (auto-generada)
├── includes/
│   ├── db.php         # Conexión PDO + creación de tabla
│   ├── header.php     # Navbar y head HTML
│   └── footer.php     # Footer y scripts JS
├── css/
│   └── styles.css     # Estilos del tema Agency (Bootstrap)
├── js/
│   ├── main.js        # Búsqueda, validación JS, preview imagen, toasts
│   └── scripts.js     # Scripts del tema Agency (navbar shrink)
└── img/
    └── cafes/         # Imágenes subidas por los usuarios
```

---

## Funcionalidades

- **CRUD completo** sobre la tabla `cafes` (Crear, Leer, Actualizar, Eliminar)
- **Búsqueda en tiempo real** por nombre u origen (JavaScript / DOM)
- **Validación de formularios** en frontend (JS) y backend (PHP)
- **Subida de imágenes** con preview antes de enviar
- **Calificación con estrellas** (1–5)
- **Toast de confirmación** al guardar o editar un cafe
- **Navbar activo** según la página actual
- **Diseño responsivo** adaptable a móvil y escritorio

---

## Tecnologías utilizadas

| Tecnología       | Uso                                         |
| ---------------- | ------------------------------------------- |
| PHP 8            | Backend, lógica CRUD, manejo de archivos    |
| SQLite 3 + PDO   | Base de datos persistente                   |
| HTML5 semántico  | Estructura de páginas                       |
| Bootstrap 5.2    | Diseño responsivo y componentes UI          |
| Bootstrap Icons  | Iconografía                                 |
| JavaScript (ES6) | Validación, búsqueda dinámica, DOM, toasts  |
| CSS3             | Estilos personalizados sobre el tema Agency |
| Git + GitHub     | Control de versiones                        |

---

## Autores

Jose Daniel Martinez Medina  
Jose Enrique Hernandez Lara
Programación Web — Proyecto Final
