# Arquitectura

## Visión general

La aplicación sigue una arquitectura MVC de Symfony con persistencia Doctrine:

```mermaid
flowchart LR
    Browser[Navegador] --> Router[Router Symfony]
    Router --> Controller[Controlador]
    Controller --> Form[Formulario Symfony]
    Controller --> Repository[Repositorio Doctrine]
    Controller --> EM[EntityManager]
    Repository --> DB[(Base de datos)]
    EM --> DB
    Controller --> Twig[Twig]
    Twig --> Browser
```

El front controller de `public/index.php` arranca el kernel. Los controladores reciben `Request`, entidades/resolver, formularios y servicios; usan repositorios o `EntityManagerInterface` para persistencia y renderizan plantillas Twig.

## Estructura de directorios

| Directorio/archivo | Responsabilidad |
|---|---|
| `src/Controller/` | Acciones HTTP y coordinación de formularios, repositorios y vistas. |
| `src/Entity/` | Modelo de dominio persistido mediante atributos Doctrine. |
| `src/Repository/` | Consultas Doctrine y repositorios asociados a entidades. |
| `src/Form/` | Definición de formularios Symfony. |
| `src/Security/` | Autenticador, comprobador de usuario y autorización específica de proyectos. |
| `src/EventListener/` | Reacción a eventos de seguridad y respuesta HTTP. |
| `src/Command/` | Comando de consola. |
| `templates/` | Plantillas Twig. |
| `config/` | Bundles, rutas, servicios y paquetes Symfony. |
| `migrations/` | Versiones de esquema Doctrine. |
| `assets/` | Código fuente JavaScript y CSS. |
| `public/` | Document root y front controller. |

## Capas y patrones

### Controladores

Los controladores extendidos de `Symfony\Bundle\FrameworkBundle\Controller\AbstractController` mantienen acciones HTTP. En general siguen:

1. Resolver parámetros de ruta y usuario.
2. Comprobar acceso o cargar entidades.
3. Crear/gestionar formularios.
4. Validar y persistir o eliminar.
5. Redirigir o renderizar Twig.

No se identificó una capa de casos de uso o servicios de dominio general; la lógica HTTP y parte de la lógica de presentación reside en controladores y entidades.

### Entidades y repositorios

Las entidades están en `src/Entity/` y usan atributos `#[ORM\Entity]`, `#[ORM\Column]` y relaciones Doctrine. Los repositorios extendidos de `Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository` encapsulan consultas específicas.

### Formularios

Los tipos de `src/Form/` configuran campos, opciones y validaciones. Los controladores ejecutan `handleRequest()` y comprueban `isSubmitted()`/`isValid()`.

### Seguridad

`config/packages/security.yaml` configura:

- proveedor de entidades `App\Entity\User`;
- firewall `main`;
- autenticador personalizado `App\Security\AppCustomAuthenticator`;
- `App\Security\UserChecker`;
- jerarquía de roles;
- control global que exige `ROLE_USER` fuera de `/login`.

### Plantillas

Las plantillas Twig están agrupadas por módulo y reutilizan `templates/base.html.twig` o parciales locales. Los assets se sirven mediante AssetMapper.

## Dependencias principales entre componentes

```mermaid
flowchart TD
    C[Controladores] --> F[Tipos de formulario]
    C --> R[Repositorios]
    C --> E[Entidades]
    C --> S[Servicios de seguridad]
    C --> T[Plantillas Twig]
    R --> E
    F --> E
    S --> E
    E --> D[Doctrine ORM]
    D --> DB[(Base de datos)]
```

## Configuración y arranque

- `src/Kernel.php` configura el kernel Symfony.
- `public/index.php` carga el runtime y ejecuta el kernel.
- `config/services.yaml` aplica autowiring/autoconfiguration a `src/`.
- `config/packages/` contiene configuración de Doctrine, seguridad, Twig, formularios y framework.
- `config/routes.yaml` importa rutas de configuración y puede incluir rutas del framework.

## Flujo de una petición típica

```mermaid
sequenceDiagram
    participant U as Usuario
    participant S as Symfony
    participant C as Controlador
    participant F as Formulario
    participant D as Doctrine
    participant V as Twig

    U->>S: GET/POST de ruta
    S->>C: Invoca acción
    C->>F: Crea y procesa formulario si aplica
    C->>D: Consulta o persiste entidades
    D-->>C: Entidades/repositorios
    C->>V: Renderiza plantilla con variables
    V-->>U: Respuesta HTML
```

## Límites conocidos

- No se encontró una capa de servicios de aplicación general fuera de seguridad y listeners.
- No se encontró una suite de tests en el inventario consultado; `tests/` no aparece como directorio rastreado.
- Parte de la lógica de negocio está distribuida entre controladores, entidades y repositorios.
- La descripción de base de datos debe contrastarse con las migraciones y el esquema real de la instancia.
