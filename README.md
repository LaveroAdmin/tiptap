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

## Features

- **WYSIWYG Toolbar:** Headings, lists, alignment, inline code, links, tables, HTML source view, and Media Manager integration
- **Full Localization:** English and Russian (`en` / `ru`)

## Publishing

Publish extension resources safely for customization:

```bash
php artisan admin:publish tiptap
php artisan vendor:publish --tag=lavero-admin-tiptap-views
php artisan vendor:publish --tag=lavero-admin-tiptap-lang
```

## License

The MIT License (MIT). See [LICENSE](LICENSE).
