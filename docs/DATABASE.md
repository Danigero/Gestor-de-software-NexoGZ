# Base de datos

## Configuración

Doctrine DBAL usa `%env(resolve:DATABASE_URL)%` en `config/packages/doctrine.yaml`. El ejemplo comprometido/por defecto usa MySQL; el valor concreto no se reproduce en esta documentación. Para una configuración local se debe usar `.env.local` o variables del entorno y no registrar credenciales en el repositorio.

El mapeo ORM está habilitado por atributos:

- directorio: `src/Entity/`;
- prefijo: `App\Entity`;
- naming strategy: `underscore`.
- migraciones: `migrations/`.

## Tablas y relaciones conceptuales

Las migraciones son la referencia histórica del esquema, pero el esquema real debe verificarse con `doctrine:schema:validate` y la base de datos instalada.

| Entidad | Dependencias |
|---|---|
| `User` | Lado ManyToMany con `Project`; OneToMany con `Task` asignadas. |
| `Project` | Muchos hijos: requirements, sprints, SLA plans, tareas y gastos. |
| `Requirement` | ManyToOne a `Project`; OneToMany a `Task`. |
| `Sprint` | ManyToOne a `Project`; OneToMany a `Task`. |
| `Task` | ManyToOne a `Project`, `Sprint`, `Requirement` y `User`. |
| `SlaPlan` | ManyToOne a `Project`. |
| `Expense` | ManyToOne a `Project`. |

```mermaid
erDiagram
    project ||--o{ requirement : "project_id"
    project ||--o{ sprint : "project_id"
    project ||--o{ sla_plan : "project_id"
    project ||--o{ task : "project_id"
    project ||--o{ expense : "project_id"
    requirement ||--o{ task : "requirement_id"
    sprint ||--o{ task : "sprint_id"
    user ||--o{ task : "assigned_user_id"
    user }o--o{ project : "user_project/team"
```

## Migraciones

`migrations/` contiene nueve archivos PHP de versión en el directorio actual. Los nombres incluyen creación y/o modificación de entidades y datos del esquema. Para conocer el estado real:

```bash
php bin/console doctrine:migrations:status
php bin/console doctrine:schema:validate
```

No se debe asumir que el esquema actual coincide con las entidades o migraciones sin ejecutar estas verificaciones.

## Operaciones desde el código

- Consultas específicas están en `src/Repository/*Repository.php`.
- Escritura normal mediante `EntityManagerInterface` en controladores.
- Eliminaciones/actualizaciones usan persist/flush o remove/flush.
- Muchas vistas cargan colecciones de entidades para calcular agregados en memoria.

## Comandos recomendados

```bash
php bin/console doctrine:migrations:migrate
php bin/console doctrine:migrations:status
php bin/console doctrine:mapping:info
php bin/console doctrine:schema:validate
```
