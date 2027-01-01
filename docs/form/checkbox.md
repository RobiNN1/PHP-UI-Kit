# checkbox()

Show a checkbox or a radio button.

---

```php {.function-name}
checkbox( string $name [, string $label = '', string|int $value = 0, array $options = [] ] ) : Component
```

## Parameters

$name (string) (Required) Checkbox name.

$label (string) (Optional) Checkbox label.

$value (string|int) (Optional) Value of the checkbox, the checkbox is checked if the value is greater than 0. With `items`, it is the value of the checked item.

$options (array) (Optional) Additional options.

#### Available options

| Name                | Type   | Default | Description                                                                                     |
|---------------------|--------|---------|-------------------------------------------------------------------------------------------------|
| id                  | string | ''      | Wrapper ID.                                                                                     |
| class               | string | ''      | Class for wrapper.                                                                              |
| attributes          | array  | []      | Associative array of custom attributes.                                                         |
| items               | array  | []      | Associative array `value => label` for multiple checkboxes.                                     |
| checkbox_id         | string | $name   | Checkbox ID. With `items`, the value of the item is appended.                                   |
| checkbox_attributes | array  | []      | Associative array of custom attributes for the checkbox.                                        |
| radio               | bool   | false   | Render radio buttons instead of checkboxes.                                                     |
| state               | string | ''      | Validation state. Possible values: `success`, `error`.                                          |
| feedback_text       | string | ''      | Text for the validation state. Validate the value in your code, then set `state` and this text. |
| required            | bool   | false   | Make the field required.                                                                        |
| disabled            | bool   | false   | Make the field disabled.                                                                        |
| help_text           | string | ''      | Help text below the field.                                                                      |

> The value is sent only if the checkbox is checked, and it is `0` by default.
> Use `isset($_POST['name'])` to find out whether it was checked.

## Basic Usage

```php
echo checkbox('example-checkbox', 'Example checkbox');

echo checkbox('example-radio', 'Example radio', 0, [
    'radio' => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <div class="form-check">
        <input value="0" type="checkbox" id="example-checkbox" name="example-checkbox" class="form-check-input">
        <label for="example-checkbox" class="form-check-label">Example checkbox</label>
    </div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="radio" id="example-radio" name="example-radio" class="form-check-input">
        <label for="example-radio" class="form-check-label">Example radio</label>
    </div>
</div>
```

## Multiple checkboxes

Use `items` to render a group. `[]` is appended to the name of checkboxes, so that all checked values are sent.

```php
echo checkbox('example-multiple', 'Example checkboxes', '', [
    'items' => [
        0 => 'Checkbox 1',
        1 => 'Checkbox 2',
        2 => 'Checkbox 3',
    ],
]);

echo checkbox('example-radio-multiple', 'Example radio buttons', '', [
    'items' => [
        0 => 'Radio button 1',
        1 => 'Radio button 2',
        2 => 'Radio button 3',
    ],
    'radio' => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <span>Example checkboxes</span>
    <div class="form-check">
        <input value="0" type="checkbox" id="example-multiple0" name="example-multiple[]" class="form-check-input">
        <label for="example-multiple0" class="form-check-label">Checkbox 1</label>
    </div>
    <div class="form-check">
        <input value="1" type="checkbox" id="example-multiple1" name="example-multiple[]" class="form-check-input">
        <label for="example-multiple1" class="form-check-label">Checkbox 2</label>
    </div>
    <div class="form-check">
        <input value="2" type="checkbox" id="example-multiple2" name="example-multiple[]" class="form-check-input">
        <label for="example-multiple2" class="form-check-label">Checkbox 3</label>
    </div>
</div>

<div class="mb-1">
    <span>Example radio buttons</span>
    <div class="form-check">
        <input value="0" type="radio" id="example-radio-multiple0" name="example-radio-multiple" class="form-check-input">
        <label for="example-radio-multiple0" class="form-check-label">Radio button 1</label>
    </div>
    <div class="form-check">
        <input value="1" type="radio" id="example-radio-multiple1" name="example-radio-multiple" class="form-check-input">
        <label for="example-radio-multiple1" class="form-check-label">Radio button 2</label>
    </div>
    <div class="form-check">
        <input value="2" type="radio" id="example-radio-multiple2" name="example-radio-multiple" class="form-check-input">
        <label for="example-radio-multiple2" class="form-check-label">Radio button 3</label>
    </div>
</div>
```

## States

```php
echo checkbox('checkbox-success', 'Success', 0, [
    'state' => 'success',
]);

echo checkbox('checkbox-error', 'Error', 0, [
    'state' => 'error',
]);

echo checkbox('radio-success', 'Success', 0, [
    'state' => 'success',
    'radio' => true,
]);

echo checkbox('radio-error', 'Error', 0, [
    'state' => 'error',
    'radio' => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <div class="form-check">
        <input value="0" type="checkbox" id="checkbox-success" name="checkbox-success" class="form-check-input is-valid">
        <label for="checkbox-success" class="form-check-label">Success</label>
    </div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="checkbox" id="checkbox-error" name="checkbox-error" class="form-check-input is-invalid">
        <label for="checkbox-error" class="form-check-label">Error</label>
    </div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="radio" id="radio-success" name="radio-success" class="form-check-input is-valid">
        <label for="radio-success" class="form-check-label">Success</label>
    </div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="radio" id="radio-error" name="radio-error" class="form-check-input is-invalid">
        <label for="radio-error" class="form-check-label">Error</label>
    </div>
</div>
```

## Feedback & help text

```php
echo checkbox('checkbox-error-feedback', 'Error checkbox with text', 0, [
    'state'         => 'error',
    'feedback_text' => 'Please check this',
]);

echo checkbox('checkbox-help', 'Checkbox with help text', 0, [
    'help_text' => 'Text..',
]);

echo checkbox('radio-feedback-help', 'Radio with feedback and help text', 0, [
    'state'         => 'success',
    'feedback_text' => 'Please check this',
    'help_text'     => 'Text...',
    'radio'         => true,
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="mb-1">
    <div class="form-check">
        <input value="0" type="checkbox" id="checkbox-error-feedback" name="checkbox-error-feedback" class="form-check-input is-invalid">
        <label for="checkbox-error-feedback" class="form-check-label">Error checkbox with text</label>
        <div class="invalid-feedback">Please check this</div>
    </div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="checkbox" id="checkbox-help" name="checkbox-help" class="form-check-input">
        <label for="checkbox-help" class="form-check-label">Checkbox with help text</label>
    </div>
    <div class="form-text">Text..</div>
</div>

<div class="mb-1">
    <div class="form-check">
        <input value="0" type="radio" id="radio-feedback-help" name="radio-feedback-help" class="form-check-input is-valid">
        <label for="radio-feedback-help" class="form-check-label">Radio with feedback and help text</label>
        <div class="valid-feedback">Please check this</div>
    </div>
    <div class="form-text">Text...</div>
</div>
```
