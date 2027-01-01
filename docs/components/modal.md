# modal()

Show any content in a dialog over the page.

---

```php {.function-name}
modal( string $id, array $content [, array $options = [] ] ) : Component
```

## Parameters

$id (string) (Required) Modal ID. It must be unique on the page.

$content (array) (Required) Associative array with the content of the modal.

Available keys:

| Name   | Type   | Default | Description                                       |
|--------|--------|---------|---------------------------------------------------|
| header | string | ''      | Additional header content, shown after the title. |
| title  | string | ''      | Modal title.                                      |
| body   | string | ''      | Modal body.                                       |
| footer | string | ''      | Modal footer.                                     |

$options (array) (Optional) Additional options.

#### Available options

| Name         | Type   | Default   | Description                                                                                  |
|--------------|--------|-----------|----------------------------------------------------------------------------------------------|
| class        | string | ''        | Class for wrapper.                                                                           |
| attributes   | array  | []        | Associative array of custom attributes.                                                      |
| size         | string | 'default' | Modal size. Possible values: `default`, `sm`, `lg`, `fullscreen`.                            |
| button       | array  | []        | Trigger button. `title` is required, for the rest see [available button options](button.md). |
| hide_button  | bool   | false     | Do not show the trigger button.                                                              |
| close_button | bool   | true      | Show the close button in the header.                                                         |
| always_open  | bool   | false     | Open the modal automatically when the page is loaded.                                        |

> If `button` is not set, the modal has no trigger button and opens automatically.
>
> To open the modal from your own element instead, set `button` together with `hide_button`.
>
> Automatic opening needs JS code that is added to the page by [`layout()`](../layout/layout.md).

## Basic Usage

```php
echo modal('example', [
    'title'  => 'Modal title',
    'body'   => 'Modal body',
    'footer' => button('Close', 'button', ['attributes' => ['data-bs-dismiss' => 'modal']]).
                button('Save', 'button', ['color' => 'success']),
], [
    'button' => ['title' => 'Open Modal'],
]);
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-example">Open Modal</button>
<div class="modal fade" id="modal-example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Modal body</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success">Save</button>
            </div>
        </div>
    </div>
</div>
```

## Sizes

```php
echo modal('example-sm', [
    'title' => 'Modal title',
    'body'  => 'Modal body',
], [
    'button' => ['title' => 'Open Small Modal'],
    'size'   => 'sm',
]);

echo modal('example-default', [
    'title' => 'Modal title',
    'body'  => 'Modal body',
], [
    'button' => ['title' => 'Open Default Modal'],
]);

echo modal('example-lg', [
    'title' => 'Modal title',
    'body'  => 'Modal body',
], [
    'button' => ['title' => 'Open Large Modal'],
    'size'   => 'lg',
]);

echo modal('example-fullscreen', [
    'title' => 'Modal title',
    'body'  => 'Modal body',
], [
    'button' => ['title' => 'Open Full Screen Modal'],
    'size'   => 'fullscreen',
]);
```

<span class="html-output">HTML Output</span>

```html
<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-example-sm">Open Small Modal</button>
<div class="modal fade" id="modal-example-sm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Modal body</div>
        </div>
    </div>
</div>

<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-example-default">Open Default Modal</button>
<div class="modal fade" id="modal-example-default" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Modal body</div>
        </div>
    </div>
</div>

<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-example-lg">Open Large Modal</button>
<div class="modal fade" id="modal-example-lg" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Modal body</div>
        </div>
    </div>
</div>

<button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modal-example-fullscreen">Open Full Screen Modal</button>
<div class="modal fade" id="modal-example-fullscreen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Modal body</div>
        </div>
    </div>
</div>
```
