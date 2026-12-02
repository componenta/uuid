# Componenta Uuid

Compatibility DI provider for Ramsey UUID.

This package exists for projects that still need Ramsey's `UuidFactoryInterface` registered through Componenta configuration. New domain code should prefer `componenta/identity` and depend on `Componenta\Identity\UuidInterface` or `Componenta\Identity\UuidFactoryInterface`.

## Installation

```bash
composer require componenta/uuid
```

## Requirements

- PHP 8.4+
- `ramsey/uuid`
- `componenta/config` 1, 2, 3 or 4, with the PHP version required by the selected Config release

## Related Packages

| Package | Why it matters here |
|---|---|
| `ramsey/uuid` | This package registers Ramsey `UuidFactoryInterface`. |
| `componenta/config` | `ConfigProvider` returns dependency metadata. |
| `componenta/di` | Consumes the registered Ramsey UUID factory. |
| `componenta/identity` | Preferred package for new Componenta UUID value objects and generators. |

## What It Provides

`Componenta\Uuid\ConfigProvider` registers Ramsey's `UuidFactoryInterface` factory:

```php
use Componenta\Uuid\ConfigProvider;
use Ramsey\Uuid\UuidFactoryInterface;

$config = (new ConfigProvider())();
$factory = $config['dependencies']['factories'][UuidFactoryInterface::class];

$uuidFactory = $factory();
```

## Boundary

The package does not define a Componenta UUID value object. It is a compatibility provider only. Prefer `componenta/identity` for framework-level identity contracts and domain UUID abstractions.

Each direct factory call creates a Ramsey factory. UUID generation, parsing, and ordering follow the installed Ramsey release. Container-managed reuse follows the container's service lifetime.

Composer selects Brick Math 0.8.16 or later. This supplies the byte conversion used by Ramsey UUIDv7 on 32-bit PHP.
