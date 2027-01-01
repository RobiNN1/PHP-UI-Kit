# menu()

Show a navigation bar, usually at the top of the website.

---

```php {.function-name}
menu( string $id, array $items [, array $options = [] ] ) : Component
```

## Parameters

$id (string) (Required) Menu ID. It must be unique on the page.

$items (array) (Required) Array of items, each item is an array with options.

Options for each item:

| Name       | Type   | Default | Description                                               |
|------------|--------|---------|-----------------------------------------------------------|
| title      | string | ''      | Item title.                                               |
| link       | string | ''      | Item link.                                                |
| class      | string | ''      | Item class.                                               |
| new_window | bool   | false   | Open the link in a new window.                            |
| active     | bool   | false   | Mark the item as active.                                  |
| custom     | string | ''      | Custom HTML. If it is set, the other options are ignored. |

> To add a dropdown, put its items directly into the item next to `title`, see the example below.
> They support the same options as [dropdown items](dropdown.md).
>
> Items under the `right` key are aligned to the right side.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default                        | Description                                                 |
|------------|--------|--------------------------------|-------------------------------------------------------------|
| class      | string | ''                             | Class for wrapper.                                          |
| attributes | array  | []                             | Associative array of custom attributes.                     |
| item_class | string | ''                             | Class for item.                                             |
| dark       | bool   | false                          | Use the dark version.                                       |
| brand      | array  | ['title' => '', 'link' => '#'] | Site name and its link. It is shown only if `title` is set. |

## Basic Usage

```php
echo menu('example', [
    ['title' => 'Link 1', 'link' => 'link1.php'],
    ['custom' => button('Button')], // Any HTML
    // Dropdown, its items can use everything that dropdown() supports (e.g. divider)
    [
        'title' => 'Dropdown', // Required, title of the dropdown button
        ['title' => 'Sub Link 1', 'link' => 'sub_link1.php'],
        ['title' => 'Sub Link 2', 'link' => 'sub_link2.php'],
    ],
    // Items on the right side
    'right' => [
        ['title' => 'Right Link 1', 'link' => 'right1.php'],
        ['title' => 'Right Link 2', 'link' => 'right2.php'],
    ],
]);
```

<span class="html-output">HTML Output</span>

```html
<nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-example">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-example">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="link1.php">Link 1</a></li>
                <li class="nav-item"><button type="button" class="btn btn-secondary">Button</button></li>
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Dropdown</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="sub_link1.php">Sub Link 1</a></li>
                        <li><a class="dropdown-item" href="sub_link2.php">Sub Link 2</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="right1.php">Right Link 1</a></li>
                <li class="nav-item"><a class="nav-link" href="right2.php">Right Link 2</a></li>
            </ul>
        </div>
    </div>
</nav>
```

## Dark version

```php
echo menu('example-dark', [
    ['title' => 'Link 1', 'link' => 'link1.php'],
    'right' => [
        [
            'title' => 'Dropdown',
            ['title' => 'Sub Link 1', 'link' => 'sub_link1.php'],
            ['title' => 'Sub Link 2', 'link' => 'sub_link2.php'],
        ],
        ['title' => 'Right Link 1', 'link' => 'right1.php'],
    ],
], [
    'dark' => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-example-dark">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-example-dark">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="link1.php">Link 1</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Dropdown</a>
                    <ul class="dropdown-menu" data-bs-theme="dark">
                        <li><a class="dropdown-item" href="sub_link1.php">Sub Link 1</a></li>
                        <li><a class="dropdown-item" href="sub_link2.php">Sub Link 2</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="right1.php">Right Link 1</a></li>
            </ul>
        </div>
    </div>
</nav>
```

## Brand

```php
echo menu('example-brand', [
    ['title' => 'Link 1', 'link' => 'link1.php'],
    ['title' => 'Link 2', 'link' => 'link2.php'],
], [
    'brand' => [
        'title' => 'Brand title',
        'link'  => 'index.php',
    ],
]);
```

<span class="html-output">HTML Output</span>

```html
<nav class="navbar navbar-expand-lg bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Brand title</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-example-brand">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-example-brand">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="link1.php">Link 1</a></li>
                <li class="nav-item"><a class="nav-link" href="link2.php">Link 2</a></li>
            </ul>
        </div>
    </div>
</nav>
```
