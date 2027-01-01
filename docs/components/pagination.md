# pagination()

Show links to the pages of a longer list.

---

```php {.function-name}
pagination( array $items [, array $options = [] ] ) : Component
```

## Parameters

$items (array) (Required) Array of page numbers.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type       | Default   | Description                                                    |
|------------|------------|-----------|----------------------------------------------------------------|
| id         | string     | ''        | Wrapper ID.                                                    |
| class      | string     | ''        | Class for wrapper.                                             |
| attributes | array      | []        | Associative array of custom attributes.                        |
| item_class | string     | ''        | Class for item.                                                |
| link       | string     | ''        | Link template, `%s` is replaced with the page number.          |
| current    | int        | 1         | Current page. Must be an int.                                  |
| disabled   | int/string | 0         | Disabled page number, or `prev` / `next` to disable that link. |
| prev_next  | bool       | true      | Show the previous and next links.                              |
| prev_title | string     | '&laquo;' | Title of the previous link.                                    |
| next_title | string     | '&raquo;' | Title of the next link.                                        |

## Basic Usage

```php
echo pagination([1, 2, 3, 4], [
    'link' => 'page.php?p=%s',
]);
```

<span class="html-output">HTML Output</span>

```html
<ul class="pagination">
    <li class="page-item"><a class="page-link" href="page.php?p=1">&laquo;</a></li>
    <li class="page-item active"><a class="page-link" href="page.php?p=1">1</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=2">2</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=3">3</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=4">4</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=2">&raquo;</a></li>
</ul>
```

## Disabled links

The component does not know how many pages there are, so the next link on the last page would lead to a page that does not exist.
Set `disabled` to `next` on the last page, and to `prev` on the first one.

```php
echo pagination([1, 2, 3], [
    'link'     => 'page.php?p=%s',
    'current'  => 3,
    'disabled' => 'next',
]);
```

<span class="html-output">HTML Output</span>

```html
<ul class="pagination">
    <li class="page-item"><a class="page-link" href="page.php?p=2">&laquo;</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=1">1</a></li>
    <li class="page-item"><a class="page-link" href="page.php?p=2">2</a></li>
    <li class="page-item active"><a class="page-link" href="page.php?p=3">3</a></li>
    <li class="page-item disabled"><a class="page-link" href="page.php?p=4">&raquo;</a></li>
</ul>
```
