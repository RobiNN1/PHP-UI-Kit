# tabs()

Split content into tabs, only one of them is visible at a time.

---

```php {.function-name}
tabs( string $id, array $items [, array $options = [] ] ) : Component
```

## Parameters

$id (string) (Required) Tabs ID. It must be unique on the page.

$items (array) (Required) Array of tabs, each tab is an array with options.

Options for each tab:

| Name    | Type   | Default | Description                                                                    |
|---------|--------|---------|--------------------------------------------------------------------------------|
| title   | string | ''      | Tab title in the navigation. Required.                                         |
| content | string | ''      | Tab content. Required.                                                         |
| active  | bool   | false   | Open this tab by default. If it is not set for any tab, the first one is open. |

$options (array) (Optional) Additional options.

#### Available options

| Name           | Type   | Default | Description                                                |
|----------------|--------|---------|------------------------------------------------------------|
| class          | string | ''      | Class for the navigation.                                  |
| attributes     | array  | []      | Associative array of custom attributes for the navigation. |
| nav_item_class | string | ''      | Class for every navigation item.                           |
| tab_item_class | string | ''      | Class for the content of every tab.                        |

## Basic Usage

```php
echo tabs('example', [
    ['title' => 'Tab 1', 'content' => 'Content 1'],
    ['title' => 'Tab 2', 'content' => 'Content 2'],
]);
```

<span class="html-output">HTML Output</span>

```html
<div id="tabs-example">
    <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="example-tab1-link" data-bs-toggle="tab" data-bs-target="#example-tab1" type="button" role="tab" aria-controls="example-tab1">Tab 1</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="example-tab2-link" data-bs-toggle="tab" data-bs-target="#example-tab2" type="button" role="tab" aria-controls="example-tab2">Tab 2</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="example-tab1" role="tabpanel" aria-labelledby="example-tab1-link">Content 1</div>
        <div class="tab-pane fade" id="example-tab2" role="tabpanel" aria-labelledby="example-tab2-link">Content 2</div>
    </div>
</div>
```
