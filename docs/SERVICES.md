# Servicios y lógica auxiliar

No se identificó una capa amplia de servicios de dominio en `src/Service/` (el directorio no existe en el inventario). Los componentes principales fuera de controladores/repositories son:

## `ProjectAccess`

Archivo: `src/Security/ProjectAccess.php`.

- Centraliza `requireProjectView()` y otras comprobaciones de acceso usadas por controladores.
- Se comporta como servicio inyectado/autowireado.
- Combina usuario autenticado y entidad `Project`.

## `AppCustomAuthenticator`

Archivo: `src/Security/AppCustomAuthenticator.php`.

Es un autenticador de Symfony y no un servicio de negocio. Lee el request de login, construye el passport y determina la redirección.

## `UserChecker`

Archivo: `src/Security/UserChecker.php`.

Integra comprobaciones de usuario en el flujo de SecurityBundle.

## Event listeners

| Archivo | Responsabilidad visible/nombre |
|---|---|
| `src/EventListener/LoginAttemptListener.php` | Manejo de intentos de login. |
| `src/EventListener/EnforceActiveAccountListener.php` | Aplicación de condición de cuenta activa. |
| `src/EventListener/NoStoreResponseListener.php` | Evita almacenamiento en respuestas según su configuración. |
| `src/EventListener/SecurityHeadersListener.php` | Añade cabeceras de seguridad a respuestas. |

## Comando de consola

Archivo: `src/Command/PromoteUserToAdminCommand.php`.

Promueve un usuario a administrador desde consola. La firma/nombre exactos y argumentos deben consultarse en el atributo `#[AsCommand]` y el método `configure()/execute()` del archivo.

Ejecutar:

```bash
php bin/console list
php bin/console help <nombre_del_comando>
```

No se debe inventar el nombre o argumentos hasta verificar `php bin/console list`.

## Repositorios

Los repositorios contienen consultas específicas de Doctrine:

- `src/Repository/UserRepository.php`
- `ProjectRepository.php`
- `RequirementRepository.php`
- `SprintRepository.php`
- `TaskRepository.php`
- `SlaPlanRepository.php`
- `ExpenseRepository.php`

Se usan inyección de dependencias desde controladores. Consultas identificadas incluyen búsquedas por texto/visibilidad en proyectos y tareas según los métodos definidos en cada repositorio.

## Dependencias

```mermaid
flowchart TD
    C[Controlador] --> PR[ProjectAccess]
    C --> R[Repositorios]
    C --> EM[EntityManager]
    FW[SecurityBundle] --> AUTH[AppCustomAuthenticator]
    FW --> CHECK[UserChecker]
    EVENTS[Kernel/HTTP/Security events] --> LISTENERS[Event listeners]
    CONSOLE[Console] --> CMD[PromoteUserToAdminCommand]
```
