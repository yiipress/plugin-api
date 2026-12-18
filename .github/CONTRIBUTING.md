# Contributing to YiiPress Plugin API

Thank you for helping improve YiiPress.

## Before you start

- Check the [issues](https://github.com/yiipress/plugin-api/issues) and existing pull requests.
- Keep the API usable without the engine or native rendering extensions.
- Consider existing processors when changing an interface, a constructor or a public property.
  Explain any compatibility impact and coordinate changes with the [engine](https://github.com/yiipress/engine).

## Development

Use PHP 8.5 with mbstring and Composer 2. Run the following commands in the repository root.

```shell
composer install
composer test
composer phpstan
composer check-dependencies
composer format
```

Run `composer mutation` with Xdebug coverage enabled to run Infection.
Use PHPUnit to cover behavioral changes and update the README when the public API changes.
The automatic formatting workflow runs Rector and PHP CS Fixer on writable pull request branches.
