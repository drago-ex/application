# Drago Application

Base classes for Nette controls, templates and form factories, and flash message types.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://github.com/drago-ex/application/blob/main/license)
[![PHP version](https://badge.fury.io/ph/drago-ex%2Fapplication.svg)](https://badge.fury.io/ph/drago-ex%2Fapplication)
[![Tests](https://github.com/drago-ex/application/actions/workflows/tests.yml/badge.svg)](https://github.com/drago-ex/application/actions/workflows/tests.yml)
[![Coding Style](https://github.com/drago-ex/application/actions/workflows/coding-style.yml/badge.svg)](https://github.com/drago-ex/application/actions/workflows/coding-style.yml)

## Requirements

- PHP >= 8.3, < 9
- Nette Framework
- Composer

## Installation

```
composer require drago-ex/application
```

## ExtraControl

Extend `Drago\Application\UI\ExtraControl` instead of `Nette\Application\UI\Control`.

### AJAX request

Shortcut for the presenter check:
```php
$this->isAjax();
```

### Presenter helpers

These methods call the corresponding presenter method, so they are useful when an action should affect the whole page rather than only the control.

```php
$this->addRedirect('Homepage:default'); // Redirects the presenter.
$this->addRedraw('content'); // Marks a presenter snippet for redraw (null redraws all snippets).
$this->addFlashMessage('Changes saved.', 'success'); // Adds a presenter flash message.
```

### Translator

The control translates its template and `translate()` with the translator of the presenter (`getTranslator()`, which drago-ex/translator adds), so a control needs no wiring. Set the public `$translator` property only for another translator than the one of the presenter. Without any translator the control works too: its template prints the texts unchanged and `translate()` returns the message as-is or formats its parameters with `vsprintf()`.

```php
$label = $this->translate('Hello %s', $name);
```

### Form component by name

Returns the form control, or `null` when the component is not a form control (for example a container):

```php
$form = $this['factory'];
$submitButton = $this->getFormComponent($form, 'submit');
$submitButton->setCaption('Edit');
```

## Form Factory

`Drago\Application\UI\Factory` creates forms with the translator set (autowired). Extend it for a typed factory of another form class, for example `ExtraForms` from `drago-ex/form`:

```php
use Drago\Form\ExtraForms;

/**
 * @extends \Drago\Application\UI\Factory<ExtraForms>
 */
readonly class Factory extends \Drago\Application\UI\Factory
{
	protected function createForm(): ExtraForms
	{
		return new ExtraForms;
	}
}
```

## ExtraTemplate

A base template class with the variables Nette passes to every template (`$presenter`, `$control`, `$user`, `$baseUrl`, `$basePath`, `$flashes`).

Use it in presenter or control PHPDoc:
```php
/**
 * @property-read Drago\Application\UI\ExtraTemplate $template
 */
class Presenter {}
```

In Latte, declare the template type and the flash messages:
```latte
{templateType Drago\Application\UI\ExtraTemplate}
{varType Drago\Application\UI\Flashes[] $flashes}
```

## Flash message alert types

[`Drago\Application\UI\Alert`](https://github.com/drago-ex/application/blob/main/src/Application/UI/Alert.php) defines `Success`, `Danger`, `Warning` and `Info`:

```php
$this->flashMessage('Saved.', Alert::Success);
```
