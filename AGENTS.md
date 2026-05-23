# AGENTS.md

Guia de trabajo para agentes IA en este plugin WordPress.

## Proyecto

- Plugin: Remove Fields Quick Edit
- Cliente/Marca: Chip Tecnologia
- Entrada principal: `remove-fields-quick-edit.php`
- Namespace: `RemoveFieldsQuickEdit`
- Text domain: `remove-fields-quick-edit`
- Version: `1.0.0`
- Objetivo: quitar campos innecesarios de edicion rapida y edicion por lotes en el admin de WordPress.
- Shortcodes: ninguno.
- CPTs: ninguno.
- Opciones: ninguna.
- Integraciones: WordPress admin list tables, quick edit, bulk edit, campos agregados por tema/plugin.
- Dependencias: WordPress Plugin API, jQuery admin, `inline-edit-post`.

## Campos removidos

Mantener centralizada la lista de campos en `RemoveFieldsQuickEdit\Admin\QuickEditFieldRemover::FIELD_NAMES`.

Campos actuales:

- `page_template`
- `cs_replacement_main-footer`
- `cs_replacement_smartmag-primary`

Si se agregan mas campos, actualizar:

- `src/Admin/QuickEditFieldRemover.php`
- `assets/css/admin-quick-edit.css`
- `README.md`

## Arquitectura

El plugin usa una estructura liviana:

- El archivo principal solo define metadata, constantes, autoload y bootstrap.
- `autoload.php` implementa PSR-4 simple sin Composer.
- `src/Bootstrap/Plugin.php` registra servicios segun contexto.
- `src/Admin/QuickEditFieldRemover.php` registra hooks y assets del administrador.
- `assets/js/admin-quick-edit.js` remueve campos dinamicos del DOM.
- `assets/css/admin-quick-edit.css` oculta campos mientras carga el script.

No agregar Composer, frameworks ni pantallas de configuracion salvo que el pedido lo justifique.

## Reglas WordPress

- Proteger todos los PHP con `if (!defined('ABSPATH')) { exit; }`.
- Usar `declare(strict_types=1);` en archivos propios PHP.
- Cargar assets admin solo en `edit.php`.
- Usar handles con prefijo `rfqe-`.
- No tocar datos persistentes del usuario.
- No borrar ni modificar metadatos de posts; este plugin solo cambia la UI.
- Internacionalizar cualquier texto visible nuevo con el text domain `remove-fields-quick-edit`.

## Seguridad

Este plugin no procesa formularios ni requests propios. Si se agrega una pantalla o accion:

- Validar capability.
- Validar nonce.
- Sanitizar entradas.
- Escapar salidas.
- Delegar logica fuera del archivo principal.

## Validacion

Validacion minima antes de entregar cambios:

```bash
php -l remove-fields-quick-edit.php
php -l autoload.php
php -l src/Bootstrap/Plugin.php
php -l src/Admin/QuickEditFieldRemover.php
```

Validacion manual:

- Probar edicion rapida en paginas.
- Probar edicion rapida en entradas.
- Probar edicion por lotes.
- Confirmar que los campos removidos no aparecen y que guardar otros campos sigue funcionando.

## Commit convencional

Usar formato:

```text
type(scope): description
```

Ejemplo para este plugin:

```text
feat(admin): remove unused quick edit fields
```
