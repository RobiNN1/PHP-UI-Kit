# Installation

Installation and usage guide.

---

## Requirements

- PHP 8.5 or higher

## Getting Started

Install the package by running

```bash
composer require robinn/uikit
```

Composer also loads the helper functions, so you can use them right after including `vendor/autoload.php`.

## Usage

Components can be called in several ways. All of them have the same parameters and output, so it's up to you which one you choose.

#### Helper functions

Every component has a helper function.

```php
require_once __DIR__.'/vendor/autoload.php';

ob_start();

echo 'HTML code';
echo alert('Default');

echo layout(ob_get_clean(), [
    'title' => 'Site title',
]);
```

#### UI Kit object

Components are also available as methods of the [`UiKit`](core/ui-kit.md) object.

```php
use RobiNN\UiKit\UiKit;

$uikit = new UiKit();

ob_start();

echo 'HTML code';
echo $uikit->alert('Default');

echo $uikit->layout(ob_get_clean(), [
    'title' => 'Site title',
]);
```

> Helper functions use their own object, which is returned by the `get_ui()` function.
> If you use both ways in one project, use `get_ui()` instead of `new UiKit()`, so that they share the same config.

#### In template

In [Twig](https://twig.symfony.com) templates, components are available as functions.

```php
$html = get_ui()
    ->addPath(__DIR__.'/templates') // Path to dir with custom templates
    ->render('page'); // page.twig in templates/ dir

echo layout($html, [
    'title' => 'Site title',
]);
```

`page.twig`

```twig
HTML code
{{ alert('Default') }}
```

> [`layout()`](layout/layout.md) is optional,
> components can be used in any project that loads a compatible CSS framework.

## Config

All options can be found [here](core/config.md).

Pass them to the constructor if you create the object yourself.

```php
$uikit = new RobiNN\UiKit\UiKit([
    'cache' => __DIR__.'/cache',
]);
```

If you use helper functions, pass them to `getInstance()` before you call the first helper.
The config is used only when the instance is created, so it is ignored in later calls.

```php
require_once __DIR__.'/vendor/autoload.php';

RobiNN\UiKit\UiKit::getInstance([
    'cache' => __DIR__.'/cache',
]);
```

Another way is to define your own `get_ui()` function.
If it is in a separate file, include that file **before** `vendor/autoload.php`, otherwise PHP fails with the `Cannot redeclare function get_ui()` error.

```php
function get_ui(): RobiNN\UiKit\UiKit {
    return RobiNN\UiKit\UiKit::getInstance([
        'cache' => __DIR__.'/cache',
    ]);
}
```
