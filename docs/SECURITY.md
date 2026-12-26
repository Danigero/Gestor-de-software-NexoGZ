# Seguridad

## Configuración

`config/packages/security.yaml` configura:

- jerarquía: `ROLE_ADMIN` implica `ROLE_USER` y `ROLE_AUDITOR`; `ROLE_AUDITOR` implica `ROLE_USER`;
- proveedor `app_user_provider` sobre `App\Entity\User`, propiedad `email`;
- firewall `main` con `App\Security\AppCustomAuthenticator`;
- `App\Security\UserChecker`;
- recuerdame;
- logout en `app_logout`;
- control de acceso global: `/login` público y el resto exige `ROLE_USER`.

## Roles

El código utiliza al menos `ROLE_USER`, `ROLE_ADMIN` y `ROLE_AUDITOR`. Algunos controladores comprueban `ROLE_ADMIN` mediante `#[IsGranted('ROLE_ADMIN')]`, especialmente creación/edición/eliminación de proyectos y acciones administrativas. `ProjectController` utiliza además el rol primario de `User` para decidir si el usuario puede ver todos los proyectos o solo los visibles.

## Autenticación

`App\Security\AppCustomAuthenticator` extiende `AbstractLoginFormAuthenticator`.

- Lee `email`, `password` y `_csrf_token` de la petición.
- Guarda el último usuario en la sesión.
- Construye un `Passport` con `UserBadge`, `PasswordCredentials`, `CsrfTokenBadge` y `RememberMeBadge`.
- Tras autenticación correcta redirige a la ruta objetivo guardada o a `app_project_index`.
- La URL de login se genera con `app_login`.

El formulario correspondiente está en `templates/security/login.html.twig`; `SecurityController::login()` muestra errores y último usuario mediante `AuthenticationUtils`.

## Comprobación de usuario

`App\Security\UserChecker` se usa como `user_checker` del firewall. Su responsabilidad debe verificarse en el archivo fuente; el código contiene lógica asociada al estado/bloqueo de la cuenta y debe ser considerado parte del control de autenticación.

## Acceso específico a proyectos

`App\Security\ProjectAccess` contiene comprobaciones adicionales de acceso a proyectos:

- requiere usuario válido;
- permite administradores/auditores según la lógica;
- comprueba pertenencia/visibilidad del proyecto.

Los controladores pasan esta clase a acciones de detalle/tablero.

## Protecciones HTTP

Los listeners incluidos son:

- `src/EventListener/LoginAttemptListener.php`: reacción a eventos de autenticación/intentos de login.
- `src/EventListener/EnforceActiveAccountListener.php`: aplicación del estado activo de cuenta.
- `src/EventListener/NoStoreResponseListener.php`: cabeceras para respuestas que no deben almacenarse.
- `src/EventListener/SecurityHeadersListener.php`: cabeceras de seguridad.

La configuración exacta de eventos se debe confirmar en sus atributos/servicios. `config/services.yaml` registra el namespace con autowiring/autoconfiguration.

## CSRF

Acciones POST usan tokens CSRF en controladores mediante `isCsrfTokenValid()` y formularios Twig/compartidos. Ejemplos: eliminación de entidades y cambios de estado.

## Logout

El firewall usa `app_logout`, invalida sesión y configura `clear_site_data`. `SecurityController::logout()` está vacío y depende del firewall.

```mermaid
sequenceDiagram
    participant U as Usuario
    participant L as LoginController
    participant A as AppCustomAuthenticator
    participant UC as UserChecker
    participant P as Passport/UserProvider
    participant F as Firewall

    U->>L: GET /login
    L-->>U: Formulario
    U->>A: POST credenciales
    A->>P: UserBadge/password/CSRF
    P-->>UC: Usuario
    UC-->>F: Resultado
    F-->>U: Redirección a destino o /project
```

## Revisión necesaria

No se debe afirmar que existen políticas adicionales no visibles en `security.yaml`, atributos `#[IsGranted]`, `ProjectAccess` o listeners. Las reglas exactas deben validarse con `php bin/console debug:config security` y `php bin/console debug:firewall`.
