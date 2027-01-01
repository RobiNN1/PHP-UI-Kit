# accordion()

Show a list of items whose content can be expanded and collapsed.

---

```php {.function-name}
accordion( string $id, array $items [, array $options = [] ] ) : Component
```

## Parameters

$id (string) (Required) Accordion ID. It must be unique on the page.

$items (array) (Required) Associative array `item-title => content`.

$options (array) (Optional) Additional options.

#### Available options

| Name       | Type   | Default | Description                                                      |
|------------|--------|---------|------------------------------------------------------------------|
| class      | string | ''      | Class for wrapper.                                               |
| attributes | array  | []      | Associative array of custom attributes.                          |
| item_class | string | ''      | Class for item.                                                  |
| first_open | bool   | true    | Show the first item open. Set to false to have all items closed. |

## Basic Usage

```php
echo accordion('example', [
    'Accordion Item #1' => '<strong>This is the first item\'s accordion body.</strong>',
    'Accordion Item #2' => '<strong>This is the second item\'s accordion body.</strong>',
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="accordion" id="accordion-example">
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading-example1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-example1" aria-expanded="true" aria-controls="collapse-example1">Accordion Item #1</button>
        </h2>
        <div id="collapse-example1" class="accordion-collapse collapse show" aria-labelledby="heading-example1" data-bs-parent="#accordion-example">
            <div class="accordion-body"><strong>This is the first item's accordion body.</strong></div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header" id="heading-example2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-example2" aria-expanded="false" aria-controls="collapse-example2">Accordion Item #2</button>
        </h2>
        <div id="collapse-example2" class="accordion-collapse collapse" aria-labelledby="heading-example2" data-bs-parent="#accordion-example">
            <div class="accordion-body"><strong>This is the second item's accordion body.</strong></div>
        </div>
    </div>
</div>
```
