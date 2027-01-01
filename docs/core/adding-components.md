# Adding components

Guide on how to add custom components.

---

Each component is a class that extends `Component` and has a public `render()` method.

## Simple component

A component can directly return a string.

```php
use RobiNN\UiKit\Components\Component;

class ExampleComponent extends Component {
    public function render(): string {
        return '...';
    }
}
```

## Component with a template

```php
use RobiNN\UiKit\Components\Component;

class ExampleComponent extends Component {
    protected string $component = '@my_components/example_component'; // Template without the .twig extension

    protected array $options = [
        'id'         => '',
        'class'      => '',
        'attributes' => [],
    ];

    public function render(string $text, array $options = []): Component {
        $this->options($options);

        $this->uikit->addPath(__DIR__.'/path/to/templates', 'my_components');

        return $this->setTplData([
            'text' => $text,
        ]);
    }
}
```

`example_component.twig`

```twig
<div class="example{{ class|space }}"{{ attributes|space|raw }}>{{ text }}</div>
```

`$options` contains options and their default values, all of them are available in the template.
`attributes` is converted to a string, and `id` is added to it automatically.

The `space` filter adds a space before the value if it is not empty.

## Adding a component to UI Kit

The first parameter is the name under which the component is available in PHP and in templates.

```php
$uikit->addComponent('example_component', ExampleComponent::class);
```

Then you can use it like any other component.

```php
echo $uikit->example_component('Example');
```

In template

```twig
{{ example_component('Example') }}
```

## Helper function (Optional)

Helper functions are not created automatically. If you want one, add it yourself.

```php
if (!function_exists('example_component')) {
    function example_component(string $text, array $options = []): RobiNN\UiKit\Components\Component {
        return get_ui()->example_component($text, $options);
    }
}
```

> Helper functions use the instance from `get_ui()`, so the component must be registered there: `get_ui()->addComponent(...)`.

## open() & close()

If the class has both public `open()` and `close()` methods, they are available with the `_open` and `_close` suffix.

```php
echo $uikit->example_component_open();
// ...
echo $uikit->example_component_close();
```

In template

```twig
{{ example_component_open() }}
...
{{ example_component_close() }}
```

## Available methods

By extending the `Component` class, you have access to the UI Kit object in `$this->uikit`,
[`options()` and `attributes()`](ui-kit.md), and these methods:

### getAttributes()

Create a string from the given array of attributes. Values are escaped, null creates an attribute without a value.

```php
$this->getAttributes([
    'disabled' => null,
    'value'    => 'test',
]);

// disabled value="test"
```

### getOption()

Get a value from the component's options in the framework's `config.php`.
If the value does not exist, `default` is used, or an empty string if there is none.

```php
// E.g. alert component
// 'alert' => [
//     'colors' => [
//         'default' => 'alert-primary',
//         'success' => 'alert-success',
//         ...
//     ],
// ],
$this->getOption('colors', 'success');

// alert-success
```

> The name of the component is the last part of `$component`, so `components/alert` uses options from `alert`.
> It can be also set explicitly with the third parameter.

```php
$this->getOption('colors', 'success', 'alert');
```

### setTplData()

Set template data.

Options are passed to the template automatically. Use this method to add other data, e.g. values from parameters,
or to overwrite an option with a different value.

```php
return $this->setTplData([
    'text' => $text,
]);
```

## Generator

If you want to add a component directly to the UI Kit repository, use the generator.
It creates a class, a template for every framework, tests and documentation.

```bash
php bin/genfiles component_name
```

Add `form` as the second argument to create a form component.

```bash
php bin/genfiles component_name form
```

Then register the class in `src/Components.php` and add a helper function to `src/helpers.php`.
