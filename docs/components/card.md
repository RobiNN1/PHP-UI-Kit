# card()

Flexible and extensible content container.

---

```php {.function-name}
card( [ array $options = [] ] ) : Component
```

## Parameters

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                                                                   |
|------------|--------|---------|-------------------------------------------------------------------------------|
| id         | string | ''      | Wrapper ID.                                                                   |
| class      | string | ''      | Class for wrapper.                                                            |
| attributes | array  | []      | Associative array of custom attributes.                                       |
| top_img    | array  | []      | Image at the top. Must contain the `src` and `alt` keys, `class` is optional. |
| header     | string | ''      | Card header.                                                                  |
| top        | string | ''      | Content between the header and the body, rendered without a wrapper.          |
| body       | string | ''      | Card body.                                                                    |
| bottom     | string | ''      | Content between the body and the footer, rendered without a wrapper.          |
| footer     | string | ''      | Card footer.                                                                  |
| link       | string | ''      | URL. Renders the whole card as an `<a>` tag.                                  |

## Basic Usage

```php
echo card([
    'header' => 'Card header',
    'body'   => 'Card body',
    'footer' => 'Card footer',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="card">
    <div class="card-header">Card header</div>
    <div class="card-body">Card body</div>
    <div class="card-footer">Card footer</div>
</div>
```

## Top image

```php
echo card([
    'top_img' => ['src' => 'path/to/image.jpg', 'alt' => 'Example image'],
    'body'    => 'Card body',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="card">
    <img class="card-img-top" src="path/to/image.jpg" alt="Example image">
    <div class="card-body">Card body</div>
</div>
```

## Colored

Use the framework's color utilities or add a custom class.

```php
echo card([
    'header' => 'Card header',
    'body'   => 'Card body',
    'class'  => 'text-white bg-secondary',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="card text-white bg-secondary">
    <div class="card-header">Card header</div>
    <div class="card-body">Card body</div>
</div>
```

## As a link

```php
echo card([
    'header' => 'Card header',
    'body'   => 'Card body',
    'link'   => 'cardlink.php',
]);
```

<span class="html-output">HTML Output</span>

```html
<a class="card" href="cardlink.php">
    <div class="card-header">Card header</div>
    <div class="card-body">Card body</div>
</a>
```
