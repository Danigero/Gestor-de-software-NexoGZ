# Formularios

Los tipos están en `src/Form/`; los controladores crean el formulario, hacen `handleRequest()` y comprueban validez antes de persistir.

| Tipo | Archivo | Uso principal |
|---|---|---|
| `AdminUserCreateType` | `src/Form/AdminUserCreateType.php` | Crear usuario: nombre completo, email, contraseña, rol y proyectos. |
| `AdminUserAccessType` | `src/Form/AdminUserAccessType.php` | Modificar rol y proyectos. |
| `ProfileType` | `src/Form/ProfileType.php` | Perfil, imagen y contraseñas. |
| `ProjectType` | `src/Form/ProjectType.php` | Datos de proyecto. |
| `RequirementType` | `src/Form/RequirementType.php` | Requisitos y proyecto asociado. |
| `SprintType` | `src/Form/SprintType.php` | Sprints y proyecto asociado. |
| `TaskType` | `src/Form/TaskType.php` | Tareas y relaciones con proyecto/sprint/requisito/usuario. |
| `SlaPlanType` | `src/Form/SlaPlanType.php` | Plan SLA y proyecto asociado. |
| `ExpenseType` | `src/Form/ExpenseType.php` | Gasto y proyecto asociado. |

## Procesamiento común

```php
$form = $this->createForm(Tipo::class, $entidad);
$form->handleRequest($request);

if ($form->isSubmitted() && $form->isValid()) {
    // persist/flush o flush
}
```

Este patrón aparece en controladores reales; detalles como persistencia inicial o actualización dependen de cada acción.

## Validación

Los tipos usan opciones de Symfony Form y, en varios casos, restricciones/convenciones de entidades. Revisar las opciones `constraints`, `required`, `choice`, `empty_data` y atributos en cada archivo. No se debe asumir una política de validación única.

Ejemplos verificables de campos:

- `ProjectType`: nombre, cliente, descripción, presupuesto, moneda, metodología, estado y fechas.
- `TaskType`: título, descripción, categoría, prioridad, estado, fecha límite y relaciones.
- `ProfileType`: nombre completo, email, imagen y contraseñas.
- formularios administrativos: roles mediante `ChoiceType` y proyectos mediante `EntityType`.

## Procesamiento por módulo

- Crear: el controlador instancia una entidad nueva y persiste tras validación.
- Editar: Doctrine hidrata una entidad por parámetro de ruta; el formulario modifica el objeto y `flush()` persiste.
- Perfil/administración: contienen lógica adicional de hasheo de contraseña o actualización de relaciones.
- Eliminación: normalmente no usa estos formularios; procesa un POST y token CSRF.

## Plantillas parciales

Los módulos incluyen `_form.html.twig` y las vistas `new/edit` renderizan o incluyen esos parciales según el patrón de cada módulo.
