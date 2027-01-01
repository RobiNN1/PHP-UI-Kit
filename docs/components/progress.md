# progress()

Show one or more progress bars.

---

```php {.function-name}
progress( int|array $percent [, array $options = [] ] ) : Component
```

## Parameters

$percent (int|array) (Required) Percentage. For multiple bars, use an array of percentages or an associative array `percentage => title`.

$options (array) (Optional) Additional options.

#### Available options

| Name        | Type          | Default   | Description                                                                                                  |
|-------------|---------------|-----------|--------------------------------------------------------------------------------------------------------------|
| id          | string        | ''        | Wrapper ID.                                                                                                  |
| class       | string        | ''        | Class for wrapper.                                                                                           |
| attributes  | array         | []        | Associative array of custom attributes.                                                                      |
| item_class  | string        | ''        | Class for item.                                                                                              |
| color       | string/array  | 'default' | Bar color, or an array with a color for each bar. Possible values: `default`, `success`, `warning`, `error`. |
| auto_colors | callable/null | null      | Function that returns the color for the given percentage. Overrides `color`.                                 |
| percents    | bool          | true      | Show the percentage in the bar.                                                                              |

## Basic Usage

```php
echo progress(40);
```

<span class="html-output">HTML Output</span>

```html
<div class="progress mb-2">
    <div class="progress-bar" style="width: 40%;">40%</div>
</div>
```

## Auto colors and multiple values

The function gets the percentage of each bar and returns one of the colors.

```php
echo progress([20, 75], [
    'auto_colors' => static fn (int $percent): string => match (true) {
        $percent > 70 => 'success',
        $percent > 25 => 'warning',
        default       => 'error',
    },
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="progress mb-2">
    <div class="progress-bar bg-danger" style="width: 20%;">20%</div>
    <div class="progress-bar bg-success" style="width: 75%;">75%</div>
</div>
```

## With titles and different colors

Use an associative array to set titles and an array of `color` to set a color for each bar.

```php
echo progress([15 => 'First', 30 => 'Second', 55 => 'Third'], [
    'color' => ['error', 'warning', 'success'],
]);
```

<span class="html-output">HTML Output</span>

```html
<div class="progress mb-2">
    <div class="progress-bar bg-danger" style="width: 15%;">First 15%</div>
    <div class="progress-bar bg-warning" style="width: 30%;">Second 30%</div>
    <div class="progress-bar bg-success" style="width: 55%;">Third 55%</div>
</div>
```
