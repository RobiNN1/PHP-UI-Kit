# button()

Show a button, or a link that looks like a button.

---

```php {.function-name}
button( string $title [, string $type = 'button', array $options = [] ] ) : Component
```

## Parameters

$title (string) (Required) Button title.

$type (string) (Optional) Button type, ignored if `link` is set. Possible values: `button`, `submit`, `reset`.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type            | Default   | Description                                                                                 |
|------------|-----------------|-----------|---------------------------------------------------------------------------------------------|
| id         | string          | ''        | Button ID.                                                                                  |
| class      | string          | ''        | Button class.                                                                               |
| attributes | array           | []        | Associative array of custom attributes.                                                     |
| name       | string          | ''        | Value of the `name` attribute. Ignored if `link` is set.                                    |
| value      | string/int/null | null      | Value of the `value` attribute, null omits it. Ignored if `link` is set.                    |
| color      | string          | 'default' | Button color. Possible values: `default`, `primary`, `success`, `warning`, `error`, `info`. |
| size       | string          | 'default' | Button size. Possible values: `default`, `sm`, `lg`.                                        |
| active     | bool            | false     | Active state.                                                                               |
| disabled   | bool            | false     | Disabled state.                                                                             |
| link       | string          | ''        | URL. Renders the button as an `<a>` tag.                                                    |
| icon       | string          | ''        | CSS class of the icon, e.g. `bi bi-star`. The icon font is not included.                    |
| icon_right | bool            | false     | Show the icon after the title.                                                              |
| no_classes | bool            | false     | Remove the default button classes. Classes from `class` are kept.                           |

## Basic Usage

```php
echo button('Default');
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary">Default</button>
```

## Colors

```php
echo button('Default');

echo button('Primary', 'button', [
    'color' => 'primary',
]);

echo button('Success', 'button', [
    'color' => 'success',
]);

echo button('Warning', 'button', [
    'color' => 'warning',
]);

echo button('Error', 'button', [
    'color' => 'error',
]);

echo button('Info', 'button', [
    'color' => 'info',
]);
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary">Default</button>
<button type="button" class="btn btn-primary">Primary</button>
<button type="button" class="btn btn-success">Success</button>
<button type="button" class="btn btn-warning">Warning</button>
<button type="button" class="btn btn-danger">Error</button>
<button type="button" class="btn btn-info">Info</button>
```

## Sizes

```php
echo button('Small', 'button', [
    'size' => 'sm',
]);

echo button('Default');

echo button('Large', 'button', [
    'size' => 'lg',
]);
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary btn-sm">Small</button>
<button type="button" class="btn btn-secondary">Default</button>
<button type="button" class="btn btn-secondary btn-lg">Large</button>
```

## As a link

```php
echo button('Link', 'button', [
    'link' => 'link.php',
]);
```

<span class="html-output">HTML Output</span>

```html
<a href="link.php" class="btn btn-secondary">Link</a>
```

## With an icon

The icon is rendered as an `<i>` tag, you have to load the icon font (e.g. [Bootstrap Icons](https://icons.getbootstrap.com)) yourself.

```php
echo button('Star', 'button', [
    'icon' => 'bi bi-star',
]);

echo button('Next', 'button', [
    'icon'       => 'bi bi-arrow-right',
    'icon_right' => true,
]);
```

HTML output:

```xhtml
<button type="button" class="btn btn-secondary"><i class="bi bi-star"></i> Star</button>
<button type="button" class="btn btn-secondary">Next <i class="bi bi-arrow-right"></i></button>
```

## Active & disabled state

```php
echo button('Active', 'button', [
    'active' => true,
]);

echo button('Disabled', 'button', [
    'disabled' => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary active">Active</button>
<button type="button" class="btn btn-secondary disabled" disabled>Disabled</button>
```
