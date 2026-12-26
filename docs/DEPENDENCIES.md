# Dependencias

## Runtime declarado

El listado siguiente procede de `composer.json`.

| Paquete | Restricción | Uso esperado/visible |
|---|---|---|
| PHP | >=8.4 | Runtime. |
| `doctrine/doctrine-bundle` | ^3.3 | Integración Doctrine/Symfony. |
| `doctrine/doctrine-migrations-bundle` | ^4.0 | Migraciones. |
| `doctrine/orm` | ^3.7 | Mapeo y persistencia ORM. |
| `symfony/asset` | 8.1.* | Assets. |
| `symfony/asset-mapper` | 8.1.* | Mapeo de assets fuente. |
| `symfony/console` | 8.1.* | Comandos. |
| `symfony/dotenv` | 8.1.* | Variables de entorno. |
| `symfony/flex` | ^2 | Recetas e instalación de paquetes. |
| `symfony/form` | 8.1.* | Formularios. |
| `symfony/framework-bundle` | 8.1.* | Kernel y framework. |
| `symfony/mime` | 8.1.* | MIME/archivos. |
| `symfony/runtime` | 8.1.* | Arranque de aplicación. |
| `symfony/security-bundle` | 8.1.* | Seguridad/firewalls. |
| `symfony/twig-bundle` | 8.1.* | Twig. |
| `symfony/validator` | 8.1.* | Validación. |
| `symfony/yaml` | 8.1.* | Configuración YAML. |
| `twig/extra-bundle` | ^2.12\|^3.0 | Extensiones Twig adicionales. |
| `twig/twig` | ^2.12\|^3.0 | Motor de plantillas. |

Extensiones requeridas declaradas:

- `ext-ctype`;
- `ext-iconv`.

## Desarrollo

- `symfony/maker-bundle` ^1.68.

El proyecto no declara en `require-dev` PHPUnit u otros paquetes de test en `composer.json`. Si se encuentran tests fuera del inventario rastreado o un runner instalado por otra vía, su presencia debe verificarse antes de documentarlo como parte oficial.

## Symfony recipes

`symfony.lock` registra recetas para Doctrine, migrations, AssetMapper, Console, Flex, Form, Framework, Maker, routing, Security, Twig y otros paquetes. Consultar `symfony.lock` para versiones de receta y archivos generados.

## Bloque Composer relevante

- autoload `App\` → `src/`;
- autoload dev `App\Tests\` → `tests/`;
- scripts post-install/post-update ejecutan scripts Flex definidos;
- se reemplazan polyfills PHP 7.2–8.4, cuya disponibilidad real depende de Composer y PHP instalado.

## Dependencias transversales

```mermaid
flowchart TD
    App --> Symfony[Symfony 8.1]
    App --> Doctrine[Doctrine ORM/Migrations]
    App --> Twig[Twig]
    Symfony --> Security[SecurityBundle]
    Symfony --> Form[Form/Validator]
    Symfony --> Asset[AssetMapper]
    Doctrine --> DB[(Base de datos)]
```

## Comandos

```bash
composer show
composer outdated
php bin/console about
```

Para auditoría reproducible, `composer.lock` fija dependencias resuelto; `composer.json` expresa rangos declarados.
