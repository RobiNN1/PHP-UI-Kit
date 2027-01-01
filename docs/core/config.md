# Config

An overview of all configuration options.

---

Options can be set as an array when the UI Kit object is created.

```php
$uikit = new RobiNN\UiKit\UiKit([
    'cache' => __DIR__.'/cache',
]);
```

Or later using the methods below. The config object is available in the `config` property.

```php
$config = $uikit->config; // or get_ui()->config
```

#### Available options

| Name            | Type                        | Default      | Description                                                                                                                |
|-----------------|-----------------------------|--------------|----------------------------------------------------------------------------------------------------------------------------|
| cache           | string/false/CacheInterface | false        | Absolute path to a directory for compiled templates, a `Twig\Cache\CacheInterface` implementation, or false to disable it. |
| debug           | bool                        | false        | Debugging of Twig templates.                                                                                               |
| framework       | string                      | 'bootstrap5' | CSS framework.                                                                                                             |
| framework_paths | array                       | []           | Associative array `framework => path`. Included frameworks are added automatically.                                        |

## getCache()

Get the cache option.

```php
$cache = $config->getCache();
```

## setCache()

Set an absolute path, a `Twig\Cache\CacheInterface` implementation, or false.

```php
$config->setCache(__DIR__.'/path/to/cache');
```

## getDebug()

Get the debug option.

```php
$debug = $config->getDebug();
```

## enableDebug()

Enable debugging of templates.

It adds the `dump()` function to templates, and recompiles cached templates when they change.

```php
$config->enableDebug();
```

## getFramework()

Get the name of the current framework.

```php
$framework = $config->getFramework();
```

## setFramework()

Set the current framework.

```php
$config->setFramework('bootstrap5');
```

## getAllFrameworks()

Get an associative array `framework => path` of all available frameworks.

```php
$frameworks = $config->getAllFrameworks();
```

## getFrameworkPath()

Get the path to the given framework.

```php
$path = $config->getFrameworkPath('bootstrap5');
```

## setFrameworkPath()

Set an absolute path to the framework. Use it to add a new framework or to replace the included one.

```php
$config->setFrameworkPath('my_framework', __DIR__.'/path/to/my_framework');
```

## Custom framework

Only Bootstrap 5 is included. To add another framework, create a directory with this structure:

```text
my_framework/
├── config.php
└── templates/
    └── twig/
        ├── components/
        ├── form/
        └── layout/
```

`config.php` returns an array with CSS and JS files, and classes for the options of components.
Templates have the same names as components.
The easiest way is to copy `resources/bootstrap5` and modify it.

Then add the path and set it as the current framework.

```php
$uikit = new RobiNN\UiKit\UiKit([
    'framework'       => 'my_framework',
    'framework_paths' => [
        'my_framework' => __DIR__.'/path/to/my_framework',
    ],
]);
```
