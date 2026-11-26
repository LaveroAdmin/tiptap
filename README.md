# TipTap Editor for LaveroAdmin

Modern headless TipTap WYSIWYG editor field for LaveroAdmin `Model-Form`.

## Requirements

- PHP >= 8.1
- `laveroadmin/laveroadmin`: `^1.0`

## Installation

```bash
composer require laveroadmin/tiptap
php artisan admin:import tiptap
```

## Usage

Use the `tiptap` field in your `Model-Form`:

```php
$form->tiptap('content', __('Content'));
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
