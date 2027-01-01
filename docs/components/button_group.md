# button_group()

Show a group of buttons together in one line.

---

```php {.function-name}
button_group( array $items [, array $options = [] ] ) : Component
```

## Parameters

$items (array) (Required) Associative array `button-value => title`, or `button-value => options` if you need to set more than a title.

Options for each item:

| Name        | Type            | Default      | Description                                                          |
|-------------|-----------------|--------------|----------------------------------------------------------------------|
| title       | string          | ''           | Button title. Required.                                              |
| value       | string/int/null | Array key    | Value of the `value` attribute, null omits it.                       |
| link        | string          | ''           | URL. Renders the button as an `<a>` tag.                             |
| type        | string          | Group `type` | Button type. Possible values: `button`, `submit`, `reset`.           |
| class       | string          | ''           | Button class.                                                        |
| btn_options | array           | []           | Any other button options, see [available button options](button.md). |

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default   | Description                                                                 |
|------------|--------|-----------|-----------------------------------------------------------------------------|
| id         | string | ''        | Wrapper ID.                                                                 |
| class      | string | ''        | Class for wrapper.                                                          |
| attributes | array  | []        | Associative array of custom attributes.                                     |
| size       | string | 'default' | Button group size. Possible values: `default`, `sm`, `lg`.                  |
| type       | string | 'button'  | Default type for all buttons. Possible values: `button`, `submit`, `reset`. |
| item_class | string | ''        | Class for every button.                                                     |

## Basic Usage

```php
echo button_group([
    0 => 'First',
    1 => 'Second',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="btn-group" role="group">
    <button type="button" class="btn btn-secondary" value="0">First</button>
    <button type="button" class="btn btn-secondary" value="1">Second</button>
</div>
```

## Different types of buttons

```php
echo button_group([
    0          => 'First',
    1          => 'Second',
    'example'  => ['title' => 'Link', 'link' => 'link.php', 'btn_options' => ['color' => 'primary']],
    'savedata' => ['title' => 'Submit', 'type' => 'submit', 'btn_options' => ['color' => 'success', 'name' => 'savedata']],
    'btn1'     => ['title' => 'No value', 'value' => null],
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="btn-group" role="group">
    <button type="button" class="btn btn-secondary" value="0">First</button>
    <button type="button" class="btn btn-secondary" value="1">Second</button>
    <a href="link.php" class="btn btn-primary">Link</a>
    <button type="submit" class="btn btn-success" name="savedata" value="savedata">Submit</button>
    <button type="button" class="btn btn-secondary">No value</button>
</div>
```

## Sizes

```php
echo button_group([
    0 => 'First',
    1 => 'Second',
], [
    'size' => 'sm',
]);

echo button_group([
    0 => 'First',
    1 => 'Second',
]);

echo button_group([
    0 => 'First',
    1 => 'Second',
], [
    'size' => 'lg',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="btn-group btn-group-sm" role="group">
    <button type="button" class="btn btn-secondary" value="0">First</button>
    <button type="button" class="btn btn-secondary" value="1">Second</button>
</div>

<div class="btn-group" role="group">
    <button type="button" class="btn btn-secondary" value="0">First</button>
    <button type="button" class="btn btn-secondary" value="1">Second</button>
</div>

<div class="btn-group btn-group-lg" role="group">
    <button type="button" class="btn btn-secondary" value="0">First</button>
    <button type="button" class="btn btn-secondary" value="1">Second</button>
</div>
```
