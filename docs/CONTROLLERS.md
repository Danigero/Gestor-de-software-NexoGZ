# Controladores

Todos los controladores están bajo `src/Controller/` y, salvo indicación, extienden `AbstractController`.

## `AdminUserController`

Archivo: `src/Controller/AdminUserController.php`. Prefijo `/admin/users`; acciones administrativas de usuarios.

| Método/ruta | Responsabilidad |
|---|---|
| `index()` — `GET /admin/users`, `app_admin_users` | Lista usuarios mediante `UserRepository`. |
| `new()` — `GET,POST /admin/users/new`, `app_admin_user_new` | Crea usuario con `AdminUserCreateType`, valida, aplica hash y persiste. |
| `access()` — `GET,POST /admin/users/{id}/access`, `app_admin_user_access` | Modifica acceso/proyectos mediante `AdminUserAccessType`. |
| `unlock()` — `POST /admin/users/{id}/unlock`, `app_admin_user_unlock` | Restablece intentos de bloqueo y activa el usuario según la lógica existente. |
| `updateStatus()` — `POST /admin/users/{id}/status`, `app_admin_user_status` | Cambia estado activo y procesa tokens CSRF. |

Dependencias principales: `UserRepository`, `EntityManagerInterface`, `UserPasswordHasherInterface`, formularios de administración y entidades `User`/`Project`.

## `SecurityController`

Archivo: `src/Controller/SecurityController.php`.

- `login(AuthenticationUtils)` — `GET /login`, `app_login`: obtiene último usuario/error y renderiza `security/login.html.twig`. El autenticador personalizado gestiona el proceso posterior.
- `logout()` — `GET /logout`, `app_logout`: método deliberadamente vacío; el firewall procesa el logout.

## `ProfileController`

Archivo: `src/Controller/ProfileController.php`.

- `settings()` — `GET,POST /settings/profile`, `app_profile_settings`: carga `ProfileType`, actualiza el usuario autenticado y puede cambiar contraseña mediante `UserPasswordHasherInterface`.

## `ProjectController`

Archivo: `src/Controller/ProjectController.php`. Prefijo `/project`.

| Método/ruta | Responsabilidad |
|---|---|
| `index()` | Filtra/busca proyectos según rol y visibilidad; calcula contadores mostrados. |
| `new()` | Crea proyecto con `ProjectType`; restringido a `ROLE_ADMIN`. |
| `show()` | Comprueba acceso mediante `ProjectAccess` y redirige al resumen. |
| `edit()` | Edita proyecto con `ProjectType`; restringido a `ROLE_ADMIN`. |
| `summary()` | Agrega tareas, sprints, gastos y carga del equipo para `project/summary.html.twig`. |
| `delete()` | Elimina proyecto con validación CSRF; restringido a `ROLE_ADMIN`. |

## `TeamController`

Archivo `src/Controller/TeamController.php`.

- `index()` — `GET /team`, `app_team`: filtra proyectos y usuarios para la vista de equipo.
- `addMember()` — `GET,POST /team/project/{id}/add-member`, `app_project_add_member`: añade un usuario a los equipos/proyectos y persiste.

## `RequirementController`

Archivo `src/Controller/RequirementController.php`. Prefijo `/requirement`.

`index()`, `new()`, `dashboard()`, `show()`, `edit()` y `delete()` gestionan requisitos, muestran tablero y CRUD. Las operaciones usan `RequirementType`, el repositorio y/o `EntityManagerInterface`, y comprueban acceso con `ProjectAccess` donde corresponde.

## `SprintController`

Archivo `src/Controller/SprintController.php`. Prefijo `/sprint`.

`index()`, `new()`, `dashboard()`, `show()`, `edit()` y `delete()` gestionan sprints y presentan datos agregados. `dashboard()` verifica acceso al proyecto mediante `ProjectAccess`.

## `TaskController`

Archivo `src/Controller/TaskController.php`. Prefijo `/task`.

Incluye `index()`, `new()`, `show()`, `dashboard()`, `edit()`, `delete()` y `updateStatus()`. `index()` admite búsqueda y `updateStatus()` procesa cambios de estado por POST con CSRF. Varias vistas pasan por `ProjectAccess`.

## `SlaPlanController`

Archivo `src/Controller/SlaPlanController.php`. Prefijo `/sla/plan`.

Incluye índice, creación, detalle, edición y eliminación de planes SLA mediante `SlaPlanType`, repositorio/EntityManager y comprobación de acceso.

## `ExpenseController`

Archivo `src/Controller/ExpenseController.php`. Prefijo `/expense`.

Incluye índice, creación, tablero, detalle, edición y eliminación de gastos. `dashboard()` agrega gastos por proyecto/categoría según la lógica del controlador y `show()` renderiza el detalle.

## Dependencias entre controladores y otros componentes

```mermaid
flowchart LR
    AC[AdminUserController] --> UR[UserRepository]
    PC[ProjectController] --> PR[ProjectRepository]
    PC --> PA[ProjectAccess]
    RC[RequirementController] --> RR[RequirementRepository]
    SC[SprintController] --> SR[SprintRepository]
    TC[TaskController] --> TR[TaskRepository]
    EC[ExpenseController] --> ER[ExpenseRepository]
    Controllers --> Forms
    Controllers --> EM[EntityManagerInterface]
    Controllers --> Templates[Twig]
```

Las rutas anteriores se verificaron contra atributos del código y `debug:router`/el router del kernel. Para el mapa exacto de métodos HTTP, usar `php bin/console debug:router`.
