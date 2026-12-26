# Flujos de trabajo

## Inicio de sesión

1. Usuario solicita `/login`.
2. `SecurityController::login()` obtiene último nombre de usuario y error.
3. Twig renderiza el formulario.
4. El autenticador lee credenciales/CSRF y crea passport.
5. `UserChecker` participa en la comprobación del usuario.
6. En éxito se redirige al destino objetivo o `/project`.

## Crear/editar entidad

1. Controlador instancia entidad o Doctrine la resuelve por ruta.
2. Se crea el tipo de formulario correspondiente.
3. `handleRequest()` procesa POST.
4. Si está enviado y válido, se persiste/actualiza.
5. Se hace `flush()` y se redirige con 303.
6. Si no válido, se renderiza plantilla con formulario.

## Ver proyecto

1. `/project/{id}` resuelve `Project`.
2. `ProjectAccess` comprueba acceso.
3. Se redirige a `/project/{id}/summary`.
4. El resumen agrega tareas por estado, sprints, gastos y carga.

## Listado y búsqueda de proyectos

1. `/project` recibe `search`.
2. El controlador determina si el usuario tiene acceso global según rol.
3. Usa `findAll/findBySearch` o `findVisibleTo/findVisibleBySearch`.
4. Calcula contadores y renderiza índice.

## Administración de usuario

1. `/admin/users` lista usuarios.
2. `/admin/users/new` crea usuario y aplica hash.
3. `/admin/users/{id}/access` modifica rol/proyectos.
4. `/unlock`/`/status` ajustan bloqueo/estado con POST y CSRF.

## Equipo

1. `/team` presenta proyectos y usuarios según filtros/parámetros.
2. `/team/project/{id}/add-member` permite seleccionar y agregar miembro.
3. La relación ManyToMany se persiste mediante entidades/EntityManager.

## Resumen de proyecto

```mermaid
flowchart TD
    P[Project] --> T[Tasks]
    P --> S[Sprints]
    P --> E[Expenses]
    P --> U[Users]
    T --> Status[Conteo por estado]
    T --> Progress[Porcentaje completado]
    T --> Workload[Carga por usuario]
    S --> Next[Próximo/no completado]
    E --> Total[Total y por categoría]
    Status --> Twig[summary.html.twig]
    Progress --> Twig
    Next --> Twig
    Total --> Twig
    Workload --> Twig
```
