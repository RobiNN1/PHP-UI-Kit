# UI Kit

Methods that can be used directly from a UI Kit object.

---

> If you are using helper functions, replace `$uikit->` with `get_ui()->`.

## Constructor

The constructor has one optional parameter `$config`, which is an array of [config options](config.md) or a `Config` object.

```php
use RobiNN\UiKit\UiKit;

$uikit = new UiKit();

$uikit = new UiKit([
    'debug' => true,
]);
```

The config is then available in the `config` property.

```php
$framework = $uikit->config->getFramework();
```

## getInstance()

Get a shared instance. It is created on the first call, every other call returns the same object.

The `$config` parameter is the same as in the constructor, but it is used only on the first call.

```php
use RobiNN\UiKit\UiKit;

$uikit = UiKit::getInstance();
```

## get_ui()

Helper function that returns the shared instance from `getInstance()`. All other helper functions use it.

```php
$framework = get_ui()->config->getFramework();
```

See [installation](../installation.md) for how to set a custom config for it.

## Calling components

Every component is available as a method with the same name and parameters as its helper function.

```php
echo $uikit->alert('Example', 'success');
```

If the component does not exist, the method returns a message with suggestions for similar names.

## getFrameworkOption()

Get a CSS framework option using "dot" notation. Returns an empty array if the option does not exist.

All options are in the `config.php` file of the framework, e.g. `resources/bootstrap5/config.php`.

```php
$alert_default = $uikit->getFrameworkOption('alert.colors.default');
// alert-primary - in Bootstrap 5
```

## setFrameworkOption()

Set a CSS framework option using "dot" notation.

By default, the option is set for every framework.
Use the third parameter, a string or an array of names, to set it only if one of these frameworks is used.

```php
$uikit->setFrameworkOption('alert.colors.default', 'blue');
// .blue class for all CSS frameworks

$uikit->setFrameworkOption('alert.colors.default', 'blue', 'bootstrap5');
// .blue class only for Bootstrap 5
```

For example, to load CSS and JS files from your server instead of CDN:

```php
$uikit->setFrameworkOption('files', [
    'css' => ['/assets/bootstrap.min.css'],
    'js'  => ['/assets/bootstrap.bundle.min.js'],
]);
```

## checkFramework()

Check whether one of the given frameworks is used. Accepts a string or an array of names.

```php
if ($uikit->checkFramework('bootstrap5')) {
    // ...
}
```

## render()

Render a template. The name is without the `.twig` extension.

```php
echo $uikit->render('tpl_name', [
    'variable' => 'value',
]);

// Set the last parameter to true to render a template from a string
echo $uikit->render("{{ alert('Example') }}", [], true);
```

Besides components, these are also available in templates:

- `add_to_head()`, `add_to_footer()`, `add_to_js()` and `add_to_css()` functions, see [Add to](add-to.md)
- `current_framework` and `uikit_version` variables

Throws a `RuntimeException` if the template does not exist or contains an error,
the original Twig exception is available via `getPrevious()`.

## addPath()

Add a directory with your templates.

```php
$uikit->addPath(__DIR__.'/templates');

echo $uikit->render('page'); // templates/page.twig
```

Set a [namespace](https://twig.symfony.com/doc/3.x/api.html#built-in-loaders) to avoid conflicts with other templates.

```php
$uikit->addPath(__DIR__.'/templates', 'my_namespace');

echo $uikit->render('@my_namespace/page'); // templates/page.twig
```

> Each namespace can have only one directory, the next call with the same namespace (or without any) replaces it.

## addComponent()

Register a new component. See [adding components](adding-components.md) for the whole guide.

```php
$uikit->addComponent('example_component', ExampleComponent::class);
```

## getComponent()

Get the class name of the component, or null if it does not exist.

```php
$alert = $uikit->getComponent('alert');
// RobiNN\UiKit\Components\Alert
```

## Component methods

Components are returned as a `Component` object, not as a string.
It is rendered when you print it or cast it to a string, so until then you can still change it with these methods.

Only `*_close()` functions return a string.

#### options()

Set component options. It is the same as the `$options` parameter.

```php
echo $uikit->alert('Example')->options(['dismiss' => true]);
```

> Options that the component processes right when it is called (e.g. `size` and `color` of a button)
> must be set in the `$options` parameter.

#### attributes()

Add HTML attributes.

```php
echo $uikit->alert('Example')->attributes(['data-example' => 'value']);
// <div class="alert alert-primary" role="alert" data-example="value">Example</div>
```

Both methods have an optional second parameter, a string or an array of names,
to apply the change only if one of these frameworks is used.

```php
echo $uikit->alert('Example')->options(['class' => 'mb-0'], 'bootstrap5');
```

#### __toString()

Render the component. PHP calls it automatically when you use echo or cast the component to a string,
you need it only to get the string explicitly.

```php
$html = (string) $uikit->alert('Example');
```
