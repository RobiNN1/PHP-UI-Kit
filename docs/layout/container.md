# container()

Center the content and limit it to a reasonable maximum width.

---

```php {.function-name}
container_open( [ bool $fluid = false, array $options = [] ] ) : Component
container_close() : string
```

## Parameters

$fluid (bool) (Optional) Use the full width, without the maximum width.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                             |
|------------|--------|---------|-----------------------------------------|
| class      | string | ''      | Class for wrapper.                      |
| attributes | array  | []      | Associative array of custom attributes. |

## Basic Usage

```php
echo container_open();
// ...
echo container_close();
```

HTML output:

```xhtml
<div class="container">
</div>
```
