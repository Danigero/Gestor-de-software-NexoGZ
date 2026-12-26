# Entidades

Las entidades están en `src/Entity/` y usan mapeo por atributos Doctrine. Los getters/setters públicos siguen el patrón de Doctrine; abajo se documentan campos y relaciones, no cada acceso trivial individual.

## `App\Entity\User`

Archivo: `src/Entity/User.php`. Implementa `Symfony\Component\Security\Core\User\UserInterface` y `PasswordAuthenticatedUserInterface`.

- Identificador, email, contraseñas/estado y datos de perfil: consultar el archivo fuente.
- Método público relevante: `getRoles()`, `setRoles()`, `getPassword()`, `setPassword()`, `getUserIdentifier()`, `eraseCredentials()`, estado y datos de perfil; también métodos de bloqueo e intentos según el código.
- Constantes de roles verificables en la entidad: `ROLE_USER`, `ROLE_ADMIN`, `ROLE_AUDITOR` y posibles roles adicionales definidos allí.
- Relaciones: proyectos asignados mediante una colección ManyToMany con `Project` y tareas asignadas OneToMany.

## `App\Entity\Project`

Archivo: `src/Entity/Project.php`.

Campos mapeados: `id`, `name`, `client`, `description`, `total_budget` decimal, `currency`, `methodology`, `status`, `start_date`, `end_date`, `created_at`.

Relaciones:

- OneToMany con `Requirement`, `Sprint`, `SlaPlan`, `Task`, `Expense`.
- ManyToMany con `User`, siendo el lado inverso de `User.teams`.

Expone colecciones y métodos `add*/remove*` para mantener ambos lados de las relaciones.

## `App\Entity\Requirement`

Archivo: `src/Entity/Requirement.php`.

Campos: `id`, `title`, `description`, `priority`, `status`, `created_at`.

Relaciones: ManyToOne obligatorio con `Project`, OneToMany con `Task`.

## `App\Entity\Sprint`

Archivo: `src/Entity/Sprint.php`.

Campos: `id`, `name`, `description`, `start_date`, `end_date`, `status`.

Relaciones: ManyToOne obligatorio con `Project`, OneToMany con `Task`.

## `App\Entity\Task`

Archivo: `src/Entity/Task.php`.

Campos: `id`, `title`, `description`, `priority`, `status`, `type`, `due_date`, `created_at`.

Relaciones ManyToOne: `Project`, `Sprint`, `Requirement`, `User` como `assigned_user`.

## `SlaPlan`

Archivo: `src/Entity/SlaPlan.php`.

Campos: `id`, `name`, `description`, `response_commitment`, `resolution_commitment`, `created_at`.

Relación: ManyToOne con `Project`.

## `Expense`

Archivo: `src/Entity/Expense.php`.

Campos: `id`, `description`, `category`, `amount`, `date`.

Relación: ManyToOne con `Project`.

## Restricciones y consideraciones

- Las longitudes, nulabilidad y precisiones visibles están declaradas en los atributos ORM.
- Varias entidades usan nombres de propiedad con `snake_case` en el código fuente (`total_budget`, `created_at`, `assigned_user`) y Doctrine aplica naming strategy underscore al esquema.
- No se deben asumir restricciones únicas adicionales que no estén visibles en atributos o migraciones.
- Los métodos públicos deben comprobarse directamente en cada archivo porque los getters/setters se generan siguiendo los campos.

```mermaid
erDiagram
    USER ||--o{ TASK : "assigned_user"
    USER }o--o{ PROJECT : "teams"
    PROJECT ||--o{ REQUIREMENT : contains
    PROJECT ||--o{ SPRINT : contains
    PROJECT ||--o{ SLA_PLAN : contains
    PROJECT ||--o{ TASK : contains
    PROJECT ||--o{ EXPENSE : contains
    REQUIREMENT ||--o{ TASK : contains
    SPRINT ||--o{ TASK : contains
```
