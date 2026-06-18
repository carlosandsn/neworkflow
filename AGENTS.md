# New Workflow development guide

## Project

- Technical plugin key: `neworkflow`.
- Display name: `New Workflow`.
- Initial plugin version: `0.1.0`.
- Supported GLPI versions: `>= 11.0.0`.
- Supported PHP versions: `>= 8.2`.
- Runtime namespace: `GlpiPlugin\Neworkflow`.
- License: MIT.

## Structure

- Keep GLPI bootstrap functions in `setup.php`.
- Keep install and uninstall hooks in `hook.php`.
- Put runtime classes in `src/`.
- Put GLPI 11 controllers in `src/Controller/`.
- Put Twig templates in `templates/` and render them through `@neworkflow`.
- Put automated tests in `tests/`.
- Never add an `inc/` directory for new code.

## Conventions

- Follow the GLPI coding standards and PSR-12.
- Use semantic versioning.
- Do not modify GLPI core tables.
- Prefix plugin tables with `glpi_plugin_neworkflow_`.
- Use GLPI migrations and query builders instead of raw SQL.
- Store generated files under `GLPI_PLUGIN_DOC_DIR/neworkflow`, never inside the plugin directory.
- Require explicit permission checks for every user-facing action.
- Keep secrets, credentials, local configuration, and generated dependencies out of Git.

## Verification

Before committing PHP changes, run:

```shell
composer validate --strict
composer lint
```

Run integration tests from a GLPI checkout where this repository is available at
`plugins/neworkflow` and the plugin is installed and active.
