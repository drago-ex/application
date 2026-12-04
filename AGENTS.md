# Agent Guide

Use this file as package-specific guidance when working in this repository. Keep changes aligned with the existing public API, project conventions, and supported PHP range.

## Package Overview
- **Package**: `drago-ex/application`
- **Type**: library
- **Purpose**: Extension for Nette Framework, providing base classes of controls, templates and form factories, and flash message types.
- **PHP**: >=8.3 <9
- **Runtime dependencies**: nette/application (^3.2), nette/security (^3.1), nette/utils (^4.0, Translator and HtmlStringable are used directly), nette/forms (^3.1), latte/latte (^3.0)
- **License**: MIT

## Repository Layout
- `src/`: package source code.
- `tests/`: automated tests.
- `.github/`: CI workflows; keep their PHP versions and commands consistent with Composer and the package scripts.
- `composer.json`: package metadata, dependency constraints, autoloading, and available Composer scripts.

## Key Parts
- `Drago\Application\UI\ExtraControl`: control with presenter helpers: `isAjax()`, `addFlashMessage()`, `addRedraw()` and `addRedirect()` act on the presenter, not the control. There is no payload helper on purpose: the trait `Drago\UI\Dialog` of drago-ex/drago-ui sets its payload itself, so it works in any Nette Control. The translator of the control is its `$translator`, otherwise the one of the presenter (`getTranslator()` of `TranslatorAdapter` of drago-ex/translator, found by `method_exists`, so the package does not depend on it); `createTemplate()` sets it to the template of the control, because `TranslatorAdapter` sets it only to the template of the presenter; it sets it also when it is null, so `|translate` works without a translator and print the message unchanged (as Contributte Datagrid works with and without one). Projects need not pass the translator to controls by hand.
- `Factory`: typed form factory that sets the translator; `ExtraTemplate`: base template with the standard Nette variables, a copy of Nette's final `DefaultTemplate` (Nette fills a default variable only into a declared property, so keep them all); `Flashes`: only the shape of a flash message for `{varType}`, never created (the messages are `stdClass`).
- The package is PHP only: no assets, widgets or translations. The widgets of flash messages, toasts and tables, their Naja scripts and their translations are in drago-ex/drago-ui.
- Tests stub the presenter and template (`tests/Application/UI`).

## Dependencies

Composer constraints describe the package contract. Before changing integration behavior, inspect the source and the actual call sites in this package; do not infer runtime usage solely from dependency declarations.
Development dependencies include nette/tester (^2.5), nette/bootstrap (^3.2), tracy/tracy (^2.10), phpstan/phpstan-nette (^2.0).

## Essential Commands

```bash
composer tester                 # tester tests -s
composer phpstan                # phpstan analyse
```

## Conventions & Rules

- Preserve backward compatibility unless the task explicitly permits a breaking change. Check callers and public signatures before changing behavior.
- Follow the existing PHP style: strict types, explicit parameter and return types, tabs for indentation, and single-quoted strings where practical. Match nearby code when a convention is unclear.
- Keep package-specific configuration, resources, and migrations in their established directories. Do not edit generated or consuming-project files without confirming they are part of this repository’s intended output.
- Add or update focused tests for behavioral changes when this package has a runnable test setup. Do not invent test commands; use only the scripts and configuration present here.
- Update README examples and Composer metadata when a public API or supported requirement changes.
