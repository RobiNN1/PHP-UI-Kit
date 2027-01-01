# PHP UI Kit

A toolkit for developing universal web interfaces with support for multiple CSS frameworks.

![Visitor Badge](https://visitor-badge.laobi.icu/badge?page_id=RobiNN1.PHP-UI-Kit)

Components are called with the same PHP or Twig code regardless of the CSS framework, only the templates are different.
Bootstrap 5 is included, other frameworks can be [added](docs/core/config.md#custom-framework).

## Requirements

- PHP >= 8.5

## Installation

```bash
composer require robinn/uikit
```

## Basic Usage

Every component has a helper function that can be printed with echo:

```php
ob_start();

echo 'HTML code';
echo alert('Default');

echo layout(ob_get_clean(), [
    'title' => 'Site title',
]);
```

Components can also be called in a Twig template:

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

> [`layout()`](docs/layout/layout.md) is optional, components can be used in any project that loads a compatible CSS framework.

## Documentation

The documentation is available at [uikit.kelcak.com](https://uikit.kelcak.com) or in the [docs](docs/README.md) directory.
More examples are in the [examples](examples) directory.
