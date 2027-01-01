# form()

Opening and closing form tag.

---

```php {.function-name}
form_open( [ string $method = 'post', string $action = '', array $options = [] ] ) : Component
form_close() : string
```

## Parameters

$method (string) (Optional) Form method. Possible values: `get`, `post`.

$action (string) (Optional) URL that processes the form, the current page by default.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                                               |
|------------|--------|---------|-----------------------------------------------------------|
| id         | string | ''      | Form ID.                                                  |
| class      | string | ''      | Form class.                                               |
| attributes | array  | []      | Associative array of custom attributes.                   |
| name       | string | ''      | Value of the `name` attribute.                            |
| upload     | bool   | false   | Allow file uploads, adds `enctype="multipart/form-data"`. |

## Basic Usage

```php
echo form_open();
// ...
echo form_close();
```

HTML output:

```xhtml
<form method="post">
</form>
```
