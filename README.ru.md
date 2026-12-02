# Componenta Uuid

DI-провайдер совместимости для Ramsey UUID.

Пакет нужен проектам, которым все еще требуется регистрация Ramsey `UuidFactoryInterface` через Componenta configuration. Новый domain code должен предпочитать `componenta/identity` и зависеть от `Componenta\Identity\UuidInterface` или `Componenta\Identity\UuidFactoryInterface`.

## Установка

```bash
composer require componenta/uuid
```

## Требования

- PHP 8.4+
- `ramsey/uuid`
- `componenta/config` 1, 2, 3 или 4 с версией PHP, которую требует выбранный релиз Config

## Связанные пакеты

| Пакет | Зачем нужен здесь |
|---|---|
| `ramsey/uuid` | Пакет регистрирует именно Ramsey `UuidFactoryInterface`. |
| `componenta/config` | `ConfigProvider` возвращает секцию зависимостей для приложения. |
| `componenta/di` | Потребляет фабрику из конфигурации и создаёт Ramsey UUID factory. |
| `componenta/identity` | Предпочтительный пакет для новых доменных UUID-объектов значения и генераторов Componenta. |

## Что Предоставляет

`Componenta\Uuid\ConfigProvider` регистрирует фабрику для Ramsey `UuidFactoryInterface`:

```php
use Componenta\Uuid\ConfigProvider;
use Ramsey\Uuid\UuidFactoryInterface;

$config = (new ConfigProvider())();
$factory = $config['dependencies']['factories'][UuidFactoryInterface::class];

$uuidFactory = $factory();
```

## Граница

Пакет не определяет UUID-объект значения Componenta. Это только провайдер совместимости. Для идентификаторов уровня фреймворка и доменных UUID-абстракций используйте `componenta/identity`.

Каждый прямой вызов фабрики создаёт фабрику Ramsey. Генерация, разбор и порядок UUID определяются установленным релизом Ramsey. При вызове через контейнер повторное использование следует его жизненному циклу сервисов.

Composer выбирает Brick Math 0.8.16 или новее. Эта версия содержит байтовое преобразование, которое Ramsey использует для UUIDv7 на 32-битном PHP.
