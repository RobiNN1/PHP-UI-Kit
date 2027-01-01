# grid()

Column of a row, use it to build layouts of all shapes.

---

```php {.function-name}
grid_open( [ array $col_sizes = [100], array $options = [] ] ) : Component
grid_close() : string
```

## Parameters

$col_sizes (array) (Optional) Column widths in percent, see [column sizes](#column-sizes).

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                             |
|------------|--------|---------|-----------------------------------------|
| class      | string | ''      | Class for wrapper.                      |
| attributes | array  | []      | Associative array of custom attributes. |

## Basic Usage

```php
echo row_open();
echo grid_open(); // 100% column width
// ...
echo grid_close();
echo row_close();
```

HTML output:

```xhtml
<div class="row">
<div class="col-12">
</div>
</div>
```

## Column sizes

Each value is the width for one screen size, from the smallest to the largest.
In Bootstrap 5 they are `xs` (no infix, e.g. `col-12`), `sm`, `md` and `lg`, other values are ignored.
Larger screens use the last specified width.

In the example below, the column has 100% width on mobile and 50% on larger screens.

```php
echo grid_open([100, 50]);
// ...
echo grid_close();
```

HTML output:

```xhtml
<div class="col-12 col-sm-6">
</div>
```

> Bootstrap has 12 columns, so the percentages are rounded to whole columns.

#### Fractions

Instead of percentages, you can also use fractions. Both can be used together.

```php
echo grid_open(['1/1', '1/2']); // is the same as [100, 50]
// ...
echo grid_close();
```

HTML output:

```xhtml
<div class="col-12 col-sm-6">
</div>
```

#### Equal width

Use `auto` to divide the row equally between its columns.

```php
echo grid_open(['auto']);
// ...
echo grid_close();
```

HTML output:

```xhtml
<div class="col">
</div>
```

> Not every CSS framework supports this. If your layout has to work with more of them,
> add fallback values: `['auto', 100, '1/2']`. In Bootstrap 5, they are ignored.

#### Framework-specific classes

It is also possible to set classes directly for a specific framework. In that case, this framework ignores the other values.

```php
echo grid_open([100, 50, ['bootstrap5' => 'col-6']]);
// ...
echo grid_close();
```

HTML output:

```xhtml
<div class="col-6">
</div>
```
