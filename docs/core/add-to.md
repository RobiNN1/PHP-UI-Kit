# Add to

Functions for adding content to the output.

---

Everything that is added is printed by [`layout()`](../layout/layout.md), so call these methods before it.
The same content is added only once.

In templates, use the `add_to_head()`, `add_to_footer()`, `add_to_js()` and `add_to_css()` functions with the same parameters.

```twig
{{ add_to_css('body { color: #000; }') }}
```

## head()

Add tags to the head.

```php
RobiNN\UiKit\AddTo::head('<meta ...>');
```

Tags are printed in the order in which they were added. It can be changed with the second parameter:

`before` - before the CSS files of the framework.

`after` - after the CSS files of the framework (default).

In this example, main.css is loaded first and custom.css second, even though they were added in the reverse order.

```php
RobiNN\UiKit\AddTo::head('<link href="custom.css" rel="stylesheet">', 'after');
RobiNN\UiKit\AddTo::head('<link href="main.css" rel="stylesheet">', 'before');
```

## footer()

Add tags to the end of the body.

The order can be changed with the second parameter, in the same way as in `head()`.
`before` is before the JS files of the framework, `after` (default) is after them.

```php
RobiNN\UiKit\AddTo::footer('<script>...</script>');
```

## js()

Add JS code without the `<script>` tag. All code is printed in one tag at the end of the body, after all files.

```php
RobiNN\UiKit\AddTo::js('let uikit = "";');
```

## css()

Add CSS code without the `<style>` tag. All code is printed in one tag at the end of the head, after all files.

```php
RobiNN\UiKit\AddTo::css('body { color: #000; }');
```

## Custom layout

If you don't use `layout()`, print the tags in your own template with the methods below.
Call them after all components are rendered, because components can also add their own tags.

> They return only tags added by `head()` and `footer()`.
> The files of the framework, and code from `js()` and `css()`, are added by `layout()`,
> so you have to load the framework yourself.

## getHeadTags()

Get all head tags.

```php
$head_tags = RobiNN\UiKit\AddTo::getHeadTags();
```

## getFooterTags()

Get all footer tags.

```php
$footer_tags = RobiNN\UiKit\AddTo::getFooterTags();
```
