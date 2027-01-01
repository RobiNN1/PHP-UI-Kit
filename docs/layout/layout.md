# layout()

Show the whole page, including CSS and JS files.

---

```php {.function-name}
layout( string $body [, array $options = [] ] ) : Component
```

## Parameters

$body (string) (Required) Content of the `<body>` tag.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default  | Description                                                  |
|------------|--------|----------|--------------------------------------------------------------|
| lang       | string | 'en'     | Value of the `lang` attribute.                               |
| title      | string | 'UI Kit' | Page title.                                                  |
| attributes | array  | []       | Associative array of custom attributes for the `<body>` tag. |
| minify_css | bool   | true     | Minify CSS code added by `AddTo::css()`.                     |

> To add your own tags, CSS or JS code to the page, use [AddTo](../core/add-to.md).
>
> Call `layout()` after all components, so that everything they add to the page is included.

## Basic Usage

```php
echo layout('Body content', [
    'title' => 'Site Title',
]);
```

HTML output:

```xhtml
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Site Title</title>
    <link rel="stylesheet" href="path/to/bs/css/bootstrap.min.css">
</head>
<body>
Body content
<script src="path/to/bs/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```
