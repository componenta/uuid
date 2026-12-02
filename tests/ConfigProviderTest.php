<?php

declare(strict_types=1);

namespace Componenta\Uuid\Tests;

use Brick\Math\BigInteger;
use Componenta\Config\ConfigKey;
use Componenta\Uuid\ConfigProvider;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\UuidFactoryInterface;

final class ConfigProviderTest extends TestCase
{
    public function testRegistersRamseyUuidFactoryContract(): void
    {
        $factory = $this->configuredFactory();
        $first = $factory();
        $second = $factory();

        self::assertInstanceOf(UuidFactoryInterface::class, $first);
        self::assertInstanceOf(UuidFactoryInterface::class, $second);
        self::assertNotSame($first, $second);
    }

    public function testRamseyFactoryRoundTripsVersionFour(): void
    {
        $factory = ($this->configuredFactory())();
        $uuid = $factory->uuid4();
        $text = $uuid->toString();

        self::assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', $text);
        self::assertSame(16, strlen($uuid->getBytes()));
        self::assertSame($text, $factory->fromBytes($uuid->getBytes())->toString());
        self::assertSame($text, $factory->fromString(strtoupper($text))->toString());
    }

    public function testRamseyFactoryRoundTripsAndOrdersVersionSevenPast2038(): void
    {
        $factory = ($this->configuredFactory())();
        $earlierTime = new DateTimeImmutable('@2147483648.123');
        $laterTime = new DateTimeImmutable('@2147483648.124');
        $earlier = $factory->uuid7($earlierTime);
        $later = $factory->uuid7($laterTime);

        self::assertSame(7, $earlier->getFields()->getVersion());
        self::assertSame('2147483648.123', $earlier->getDateTime()->format('U.v'));
        self::assertSame('2147483648.124', $later->getDateTime()->format('U.v'));
        self::assertLessThan(0, strcmp($earlier->getBytes(), $later->getBytes()));
        self::assertSame($earlier->toString(), $factory->fromBytes($earlier->getBytes())->toString());
    }

    public function testResolvedMathSupportsUnsignedByteConversionForVersionSeven(): void
    {
        $milliseconds = '2147483648123';
        $bytes = BigInteger::of($milliseconds)->toBytes(false);

        self::assertSame($milliseconds, (string) BigInteger::fromBytes($bytes, false));
    }

    /** @return callable(): UuidFactoryInterface */
    private function configuredFactory(): callable
    {
        $config = (new ConfigProvider())();

        return $config[ConfigKey::DEPENDENCIES][ConfigKey::FACTORIES][UuidFactoryInterface::class];
    }
}
