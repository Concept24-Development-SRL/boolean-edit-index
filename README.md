<p align="center"><a href="https://www.concept24.ro" target="_blank"><img src="https://www.concept24.ro/images/settings/cRMRwgu8VIrFOtTQYJbAOzRkhV8jdMOL8Yy7qQcJ.png" width="400" alt="C24 CMS"></a></p>

# Boolean Edit Index

A Laravel Nova field that lets you switch a boolean attribute on or off directly in the resource list, without opening the edit form.

## Requirements

| | Versions |
|---|---|
| PHP | 8.2 or newer |
| Laravel | 9 – 13 |
| Laravel Nova | 4 and 5 |

## Installation

```bash
composer require concept24/boolean-edit-index
```

The service provider is discovered automatically; there is nothing to publish.

## Usage

```php
use Concept24\BooleanEditIndex\BooleanEditIndex;
use Laravel\Nova\Fields\Boolean;

public function fields(NovaRequest $request)
{
    return [
        // the switch in the list
        BooleanEditIndex::make(__('Active'), 'is_active')->onlyOnIndex(),

        // the usual field in the form
        Boolean::make(__('Active'), 'is_active')->hideFromIndex(),
    ];
}
```

## How saving works

The switch posts to `/concept24/boolean-edit-index/update/{resource}`, where `{resource}` is the URI key of the Nova resource. The change is saved only if:

- the user is logged in to Nova;
- the resource policy allows the user to update that record (otherwise 403);
- the attribute is shown as a `BooleanEditIndex` field in the list of that resource (otherwise 422);
- the value passes the update rules the resource defines for the attribute.

## Versions

| Version | Changes |
|---|---|
| 3.0.2 | Works on both Nova 4 and Nova 5 |
| 3.0.1 | Laravel 13; Nova 5 only |

## License

MIT
