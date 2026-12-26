# GestionSoftware

GestionSoftware es una aplicación web Symfony para organizar proyectos de software y sus elementos operativos: requisitos, sprints, tareas, planes SLA, gastos y equipo. El código disponible implementa autenticación, perfiles de usuario, administración de usuarios y vistas de resumen por proyecto.

## Tecnologías verificadas

- PHP >= 8.4.
- Symfony 8.1.
- Doctrine ORM 3.7 y Doctrine Migrations.
- Twig.
- Symfony AssetMapper.
- Doctrine DBAL configurado para MySQL mediante `DATABASE_URL`.
- Symfony SecurityBundle con autenticador personalizado.

## Requisitos

- PHP 8.4 o superior con las extensiones requeridas por Composer.
- Composer.
- Servidor de base de datos compatible con la configuración elegida (MySQL está indicado en el entorno incluido).
- Opcionalmente Symfony CLI para los comandos `symfony serve` y `symfony console`.
- Docker, si se usa la configuración incluida en `docker/`.

## Instalación

1. Instalar dependencias:

   ```bash
   composer install
   ```

2. Configurar variables locales. No se deben reutilizar credenciales reales ni añadir secretos al repositorio. Crear `.env.local` con una URL de base de datos propia, por ejemplo:

   ```dotenv
   APP_ENV=dev
   APP_SECRET=un_valor_local
   DATABASE_URL="mysql://USUARIO:CONTRASENA@127.0.0.1:3306/gestor_software?serverVersion=8.0.32&charset=utf8mb4"
   ```

   El valor concreto de conexión incluido en `.env` no se reproduce aquí por seguridad. Sustituirlo mediante configuración local.

3. Crear la base de datos y aplicar migraciones:

   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

   Si se usa Symfony CLI:

   ```bash
   symfony console doctrine:database:create
   symfony console doctrine:migrations:migrate
   ```

4. Instalar assets:

   ```bash
   php bin/console assets:install
   php bin/console importmap:install
   ```

5. Ejecutar la aplicación:

   ```bash
   symfony serve -d
   ```

   Sin Symfony CLI, configurar un servidor web cuyo document root sea `public/` y cuya ruta frontal sea `public/index.php`.

## Configuración

Los archivos principales son:

- `config/packages/doctrine.yaml`: conexión y mapeo ORM.
- `config/packages/security.yaml`: proveedores, firewall, autenticador y control de acceso.
- `config/packages/framework.yaml`: configuración del framework.
- `config/services.yaml`: autowiring y registro de servicios.
- `config/routes.yaml` y `config/routes/`: rutas adicionales.
- `.env`: valores por defecto no secretos y plantilla de conexión.

La aplicación usa carga automática de servicios bajo `App\` según `config/services.yaml`. Las entidades usan mapeo por atributos Doctrine.

## Uso resumido

- `/login`: inicio de sesión.
- `/project`: listado y búsqueda de proyectos.
- `/project/new`: creación de proyecto, restringida a administradores.
- `/project/{id}/summary`: resumen del proyecto.
- `/requirement`, `/sprint`, `/task`, `/sla/plan`, `/expense`: operaciones principales de sus módulos.
- `/team`: gestión visible del equipo.
- `/settings/profile`: ajustes del perfil.
- `/admin/users`: administración de usuarios.

Las rutas completas y sus métodos deben verificarse con:

```bash
php bin/console debug:router
```

## Comandos útiles

```bash
php bin/console about
php bin/console doctrine:migrations:migrate
php bin/console doctrine:migrations:status
php bin/console debug:router
php bin/console lint:container
php bin/console lint:twig templates/
php bin/console lint:yaml config/
```

## Docker

El directorio `docker/` contiene configuración de ejemplo para Nginx y Supervisor. La configuración exacta de ejecución depende de `docker-compose.yml`, `Dockerfile` y de la documentación incluida en `docker/README.md`.

## Estructura principal

```text
src/Controller/  Controladores HTTP
src/Entity/      Entidades Doctrine
src/Form/        Tipos de formulario
src/Repository/  Consultas Doctrine
src/Security/    Autenticación y control de acceso
src/EventListener/ Escucha de eventos HTTP y seguridad
templates/       Plantillas Twig
config/          Configuración Symfony
migrations/      Migraciones Doctrine
assets/          JavaScript y estilos fuente
public/          Document root y front controller
```

## Documentación técnica

- [Arquitectura](docs/ARCHITECTURE.md)
- [Controladores](docs/CONTROLLERS.md)
- [Entidades](docs/ENTITIES.md)
- [Base de datos](docs/DATABASE.md)
- [Seguridad](docs/SECURITY.md)
- [Servicios](docs/SERVICES.md)
- [Formularios](docs/FORMS.md)
- [Plantillas](docs/TEMPLATES.md)
- [Flujos de trabajo](docs/WORKFLOWS.md)
- [Dependencias](docs/DEPENDENCIES.md)

