<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyString;

/**
 * @covers \Strictify\Lazy\LazyString
 * @covers \Strictify\Lazy\Contract\AbstractLazyValue
 * @uses \Strictify\Lazy\Internal\Store
 *
 * @psalm-suppress PropertyNotSetInConstructor
 */
final class LazyStringTest extends TestCase
{
    public function testLazyString(): void
    {
        $lazy = new LazyString(fn() => '42');
        self::assertFalse($lazy->isResolved());

        self::assertSame('42', $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testToString(): void
    {
        self::assertSame('42', (string)new LazyString(fn() => '42'));
    }

    public function testKeepsNarrowType(): void
    {
        $lazy = new LazyString(fn() => $this->loadTitle());

        /** @psalm-check-type-exact $lazy = LazyString<non-empty-string> */
        $value = $lazy->getValue();

        /** @psalm-check-type-exact $value = non-empty-string */
        self::assertTrue($lazy->isResolved());
        self::assertSame('Hello', $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $lazy = new LazyString(fn() => $this->loadTitle());

        self::assertSame('Hello', $this->acceptWiderType($lazy));
    }

    /**
     * @return non-empty-string
     */
    private function loadTitle(): string
    {
        return 'Hello';
    }

    /**
     * @param LazyString<string> $lazy
     */
    private function acceptWiderType(LazyString $lazy): string
    {
        return (string)$lazy;
    }
}
