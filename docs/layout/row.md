# row()

Group of columns, use it as a wrapper for grid().

---

```php {.function-name}
row_open( [ array $options = [] ] ) : Component
row_close() : string
```

## Parameters

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                             |
|------------|--------|---------|-----------------------------------------|
| class      | string | ''      | Class for wrapper.                      |
| attributes | array  | []      | Associative array of custom attributes. |

## Basic Usage

```php
echo row_open();
// ...
echo row_close();
```

HTML output:

```xhtml
<div class="row">
</div>
```
