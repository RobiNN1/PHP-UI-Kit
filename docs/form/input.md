# input()

Show an input field with optional addons.

---

```php {.function-name}
input( string $name [, string $label = '', string|int $value = '', array $options = [] ] ) : Component
```

## Parameters

$name (string) (Required) Input name.

$label (string) (Optional) Input label.

$value (string|int) (Optional) Input value.

$options (array) (Optional) Additional options.

#### Available options

| Name             | Type   | Default   | Description                                                                                                                                                     |
|------------------|--------|-----------|-----------------------------------------------------------------------------------------------------------------------------------------------------------------|
| id               | string | ''        | Wrapper ID.                                                                                                                                                     |
| class            | string | ''        | Class for wrapper.                                                                                                                                              |
| attributes       | array  | []        | Associative array of custom attributes.                                                                                                                         |
| input_id         | string | $name     | Input ID.                                                                                                                                                       |
| input_class      | string | ''        | Input class.                                                                                                                                                    |
| input_attributes | array  | []        | Associative array of custom attributes for the input.                                                                                                           |
| placeholder      | string | ''        | Text shown when the field is empty.                                                                                                                             |
| type             | string | 'text'    | Input type, e.g. `email`, `password`, `number`, `date`, `file`. Unsupported types fall back to `text`, for checkboxes and radios use [checkbox()](checkbox.md). |
| size             | string | 'default' | Input size. Possible values: `default`, `sm`, `lg`.                                                                                                             |
| state            | string | ''        | Validation state. Possible values: `success`, `error`.                                                                                                          |
| feedback_text    | string | ''        | Text for the validation state. Validate the value in your code, then set `state` and this text.                                                                 |
| required         | bool   | false     | Make the field required.                                                                                                                                        |
| disabled         | bool   | false     | Make the field disabled.                                                                                                                                        |
| readonly         | bool   | false     | Make the field read-only.                                                                                                                                       |
| help_text        | string | ''        | Help text below the field.                                                                                                                                      |
| left_addon       | string | ''        | Text before the input.                                                                                                                                          |
| right_addon      | string | ''        | Text after the input.                                                                                                                                           |
| left_custom      | string | ''        | HTML before the input.                                                                                                                                          |
| right_custom     | string | ''        | HTML after the input.                                                                                                                                           |

## Basic Usage

```php
echo input('example', 'Example input');
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <label for="example" class="form-label">Example input</label>
    <input value="" type="text" id="example" name="example" class="form-control" aria-label="Example input">
</div>
```

## Sizes

```php
echo input('input-small', 'Small', '', [
    'size' => 'sm',
]);

echo input('input-default', 'Default');

echo input('input-large', 'Large', '', [
    'size' => 'lg',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <label for="input-small" class="form-label">Small</label>
    <input value="" type="text" id="input-small" name="input-small" class="form-control form-control-sm" aria-label="Small">
</div>

<div class="mb-1">
    <label for="input-default" class="form-label">Default</label>
    <input value="" type="text" id="input-default" name="input-default" class="form-control" aria-label="Default">
</div>

<div class="mb-1">
    <label for="input-large" class="form-label">Large</label>
    <input value="" type="text" id="input-large" name="input-large" class="form-control form-control-lg" aria-label="Large">
</div>
```

## States

```php
echo input('input-success', 'Success', '', [
    'state' => 'success',
]);

echo input('input-error', 'Error', '', [
    'state' => 'error',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <label for="input-success" class="form-label">Success</label>
    <input value="" type="text" id="input-success" name="input-success" class="form-control is-valid" aria-label="Success">
</div>

<div class="mb-1">
    <label for="input-error" class="form-label">Error</label>
    <input value="" type="text" id="input-error" name="input-error" class="form-control is-invalid" aria-label="Error">
</div>
```

## Feedback & help text

```php
echo input('input-error-feedback', 'Error input with text', '', [
    'state'         => 'error',
    'feedback_text' => 'Please enter text',
]);

echo input('input-help', 'Input with help text', '', [
    'help_text' => 'Text must be 10-100 characters long',
]);

echo input('input-feedback-help', 'Input with feedback and help text', '', [
    'state'         => 'success',
    'feedback_text' => 'Please enter text',
    'help_text'     => 'Text must be 10-100 characters long',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <label for="input-error-feedback" class="form-label">Error input with text</label>
    <input value="" type="text" id="input-error-feedback" name="input-error-feedback" class="form-control is-invalid" aria-label="Error input with text">
    <div class="invalid-feedback">Please enter text</div>
</div>

<div class="mb-1">
    <label for="input-help" class="form-label">Input with help text</label>
    <input value="" type="text" id="input-help" name="input-help" class="form-control" aria-label="Input with help text">
    <div class="form-text">Text must be 10-100 characters long</div>
</div>

<div class="mb-1">
    <label for="input-feedback-help" class="form-label">Input with feedback and help text</label>
    <input value="" type="text" id="input-feedback-help" name="input-feedback-help" class="form-control is-valid" aria-label="Input with feedback and help text">
    <div class="valid-feedback">Please enter text</div>
    <div class="form-text">Text must be 10-100 characters long</div>
</div>
```

## Addons

`left_addon` and `right_addon` wrap the content in a styled box, use them for text and icons.
`left_custom` and `right_custom` are rendered as they are, use them for buttons and other components.

```php
echo input('username', 'Username', '', [
    'left_addon' => '@',
]);

echo input('search-input', '', '', [
    'placeholder'  => 'Search...',
    'right_custom' => button('Search'),
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <label for="username" class="form-label">Username</label>
    <div class="input-group">
        <span class="input-group-text">@</span>
        <input value="" type="text" id="username" name="username" class="form-control" aria-label="Username">
    </div>
</div>

<div class="mb-1">
    <div class="input-group">
        <input value="" type="text" id="search-input" name="search-input" placeholder="Search..." class="form-control" aria-label="">
        <button type="button" class="btn btn-secondary">Search</button>
    </div>
</div>
```
