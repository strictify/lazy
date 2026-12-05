<?php

declare(strict_types=1);

namespace Strictify\Lazy\Tests;

use PHPUnit\Framework\TestCase;
use Strictify\Lazy\LazyInt;
use Strictify\Lazy\LazyValue;

/**
 * @covers \Strictify\Lazy\LazyInt
 * @uses \Strictify\Lazy\LazyValue
 * @uses \Strictify\Lazy\Internal\Store
 */
final class LazyIntTest extends TestCase
{
    public function testLazyInt(): void
    {
        $lazy = new LazyInt(fn() => 42);
        self::assertFalse($lazy->isResolved());

        self::assertSame(42, $lazy->getValue());
        self::assertTrue($lazy->isResolved());
    }

    public function testKeepsNarrowType(): void
    {
        $lazy = new LazyInt(fn() => $this->loadScore());

        /** @psalm-check-type-exact $lazy = LazyInt<int<1, 100>> */
        $value = $lazy->getValue();

        /** @psalm-check-type-exact $value = int<1, 100> */
        self::assertTrue($lazy->isResolved());
        self::assertSame(42, $value);
    }

    public function testNarrowTypeIsAcceptedWhereWiderIsExpected(): void
    {
        $lazy = new LazyInt(fn() => $this->loadScore());

        self::assertSame(42, $this->acceptWiderType($lazy));
    }

    public function testIsAcceptedAsLazyValue(): void
    {
        $lazy = new LazyInt(fn() => $this->loadScore());

        self::assertSame(42, $this->acceptLazyValue($lazy));
    }

    /**
     * @return int<1, 100>
     */
    private function loadScore(): int
    {
        return 42;
    }

    /**
     * @param LazyInt<int> $lazy
     */
    private function acceptWiderType(LazyInt $lazy): int
    {
        return $lazy->getValue();
    }

    /**
     * @param LazyValue<int> $lazy
     */
    private function acceptLazyValue(LazyValue $lazy): int
    {
        return $lazy->getValue();
    }
}
