# silverstripe-hints

A Silverstripe CMS module providing the `HintField` form field — a collapsible alert panel for the CMS edit form.

## Requirements

- PHP ^8.1
- Silverstripe Framework ^6
- Silverstripe Admin ^3

## Installation

```bash
composer require clesson-de/silverstripe-hints
```

After installation, run:

```bash
composer vendor-expose
```

## Usage

```php
use Clesson\Silverstripe\Hints\Constants\HintType;
use Clesson\Silverstripe\Hints\Forms\HintField;

// Expanded info hint (default)
$fields->addFieldToTab('Root.Main', HintField::create(
    'MyHint',
    'Important note',
    '<p>Please read this carefully before saving.</p>'
));

// Collapsed warning hint
$fields->addFieldToTab('Root.Main', HintField::create(
    'MyWarning',
    'Warning',
    '<p>This action cannot be undone.</p>'
)->setType(HintType::WARNING)->setCollapsed(true));
```

### Available types

| Constant            | Visual style |
|---------------------|-------------|
| `HintType::INFO`    | Blue        |
| `HintType::WARNING` | Yellow      |
| `HintType::DANGER`  | Red         |
| `HintType::SUCCESS` | Green       |

### API

| Method                        | Description                                    |
|-------------------------------|------------------------------------------------|
| `setContent(string $html)`    | Sets the HTML body content.                    |
| `setType(string $type)`       | Sets the alert type (use `HintType` constants). |
| `setCollapsed(bool $flag)`    | Sets whether the alert starts collapsed.       |

## Frontend Assets

The module ships with pre-compiled CSS in `client/admin/dist/`. The CSS is automatically loaded by the field when it is rendered.

If you want to modify the styles, recompile them:

### Prerequisites

```bash
nvm use 20
npm install
```

### Build

```bash
npm run build
```

This compiles `client/admin/src/scss/main.scss` → `client/admin/dist/bundle.css`.

## License

BSD 3-Clause — see [LICENSE](LICENSE).

