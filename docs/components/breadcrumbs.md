# breadcrumbs()

Show the current page's location in a hierarchical structure.

---

```php {.function-name}
breadcrumbs( array $links [, array $options = [] ] ) : Component
```

## Parameters

$links (array) (Required) Associative array `link-title => link`. The last item is the current page and is shown without a link.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                             |
|------------|--------|---------|-----------------------------------------|
| id         | string | ''      | Wrapper ID.                             |
| class      | string | ''      | Class for wrapper.                      |
| attributes | array  | []      | Associative array of custom attributes. |
| item_class | string | ''      | Class for item.                         |
| divider    | string | '/'     | Divider between items.                  |

## Basic Usage

```php
echo breadcrumbs([
    'Home'    => 'index.php',
    'Library' => 'library.php',
    'Data'    => 'data.php',
]);
```

<span class="html-output">HTML Output</span>

```html
<ol class="breadcrumb" aria-label="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
    <li class="breadcrumb-item"><a href="library.php">Library</a></li>
    <li class="breadcrumb-item active" aria-current="page">Data</li>
</ol>
```

## Dividers

Use `divider` to change the character between items.

```php
echo breadcrumbs([
    'Home'    => 'index.php',
    'Library' => 'library.php',
    'Data'    => 'data.php',
], [
    'divider' => '>',
]);
```

<span class="html-output">HTML Output</span>

```html
<ol class="breadcrumb" style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
    <li class="breadcrumb-item"><a href="library.php">Library</a></li>
    <li class="breadcrumb-item active" aria-current="page">Data</li>
</ol>
```
