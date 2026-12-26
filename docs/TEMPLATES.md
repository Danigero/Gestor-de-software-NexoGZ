# Plantillas Twig

Las plantillas están en `templates/`.

## Plantilla base

`templates/base.html.twig` contiene estructura compartida, navegación/asset mapping y bloques esperados por plantillas hija. Las plantillas consultadas extienden o usan esta base según su contenido.

## Relación controlador–plantilla

| Controlador | Plantillas principales |
|---|---|
| `AdminUserController` | `templates/admin/users/index.html.twig`, `new.html.twig`, `access.html.twig` |
| `SecurityController` | `templates/security/login.html.twig` |
| `ProfileController` | `templates/profile/settings.html.twig` |
| `ProjectController` | `templates/project/index.html.twig`, `new.html.twig`, `edit.html.twig`, `summary.html.twig`; parciales `_form.html.twig`, `_delete_form.html.twig` |
| `TeamController` | `templates/team/index.html.twig`, `team/add_member.html.twig` |
| `RequirementController` | `templates/requirement/*.html.twig` |
| `SprintController` | `templates/sprint/*.html.twig` |
| `TaskController` | `templates/task/*.html.twig` |
| `SlaPlanController` | `templates/sla_plan/*.html.twig` |
| `ExpenseController` | `templates/expense/*.html.twig` |

## Datos de controlador a vista

Las variables pasadas en `render()` son específicas de cada acción. Ejemplos:

- proyectos: `projects`, contadores y `search`;
- resumen de proyecto: proyecto, totales de tareas, porcentajes, sprints, gastos y carga;
- formularios: normalmente `form` y la entidad correspondiente;
- seguridad: `last_username` y `error`.

Las plantillas deben consultarse para conocer todas las variables porque no se debe asumir el contrato completo desde el nombre.

## Parciales

Los módulos contienen `_form.html.twig` y `_delete_form.html.twig` para reutilizar formularios y acciones de eliminación. Las vistas `new/edit` pueden incluirlos o replicar su renderizado según el archivo concreto.

## Assets

- `assets/app.js` y estilos globales se usan desde la base/configuración AssetMapper.
- Archivos por módulo: `assets/styles/project.css`, `task.css`, `expense.css`, etc.
- Scripts específicos: `login.js`, `login-showcase.js`, `project-search.js`, `sidebar-menu.js`.

Los assets reales deben comprobarse en `templates/base.html.twig` y en las plantillas que los incluyen con `asset()`/AssetMapper.

## Recorrido de datos

```mermaid
sequenceDiagram
    participant C as Controlador
    participant E as Entidad/repositorio
    participant T as Plantilla Twig
    participant B as base.html.twig

    C->>E: Consulta/persiste
    E-->>C: Objetos/colecciones
    C->>T: render(nombre, variables)
    T->>B: Extiende/includes
    B-->>T: Layout y bloques
    T-->>C: HTML
```
